<?php
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-transform,public,max-age=300,s-maxage=900');
header('Content-Type: application/json');

// Load config
$config = parse_ini_file(__DIR__ . '/config/app.ini', true);
$geminiApiKey = trim($config['ai']['gemini_api_key'] ?? '', '"');

// Database connection for plagiarism checking
include_once __DIR__ . '/config/database.php';

// ===== Helper: Extract text from a PDF using Python =====
function extractTextFromPdf($filepath) {
    $pythonScript = __DIR__ . '/analyzer.py';
    $cmd = 'python ' . escapeshellarg($pythonScript) . ' ' . escapeshellarg($filepath) . ' 2>&1';
    $output = shell_exec($cmd);
    
    if ($output === null) {
        error_log("AI Analyze: Python script returned null for: $filepath");
        return null;
    }
    
    $result = json_decode($output, true);
    if (!$result || isset($result['error'])) {
        error_log("AI Analyze: PDF extraction error for $filepath: " . ($result['error'] ?? $output));
        return null;
    }
    
    return $result;
}

// ===== Helper: Calculate text similarity using Jaccard n-gram similarity =====
function calculateSimilarity($text1, $text2) {
    if (empty($text1) || empty($text2)) return 0;
    
    // Normalize texts
    $text1 = strtolower(preg_replace('/[^a-z0-9\s]/i', '', $text1));
    $text2 = strtolower(preg_replace('/[^a-z0-9\s]/i', '', $text2));
    
    // Generate word n-grams (3-grams for better accuracy)
    $words1 = preg_split('/\s+/', trim($text1));
    $words2 = preg_split('/\s+/', trim($text2));
    
    if (count($words1) < 3 || count($words2) < 3) {
        // Fallback to word-level comparison for very short texts
        $set1 = array_unique($words1);
        $set2 = array_unique($words2);
        $intersection = count(array_intersect($set1, $set2));
        $union = count(array_unique(array_merge($set1, $set2)));
        return $union > 0 ? round(($intersection / $union) * 100) : 0;
    }
    
    $ngrams1 = [];
    $ngrams2 = [];
    
    for ($i = 0; $i <= count($words1) - 3; $i++) {
        $ngrams1[] = $words1[$i] . ' ' . $words1[$i+1] . ' ' . $words1[$i+2];
    }
    for ($i = 0; $i <= count($words2) - 3; $i++) {
        $ngrams2[] = $words2[$i] . ' ' . $words2[$i+1] . ' ' . $words2[$i+2];
    }
    
    $set1 = array_unique($ngrams1);
    $set2 = array_unique($ngrams2);
    
    $intersection = count(array_intersect($set1, $set2));
    $union = count(array_unique(array_merge($set1, $set2)));
    
    return $union > 0 ? round(($intersection / $union) * 100) : 0;
}

// ===== Helper: Check plagiarism against database uploads =====
function checkDatabasePlagiarism($currentText, $currentFilename, $currentReg) {
    $matches = [];
    $maxScore = 0;
    
    try {
        $conn = Database::getInstance();
        
        // Get all PDF uploads with their project info
        $query = "SELECT u.name as filename, u.id as upload_id, 
                         p.title as project_title, p.id as project_id,
                         s.full_name as student_name, s.reg_no,
                         uc.name as category_name, u.category as category_id
                  FROM upload u
                  JOIN project p ON u.project_id = p.id
                  JOIN student s ON p.student = s.reg_no
                  LEFT JOIN upload_category uc ON u.category = uc.id
                  WHERE u.name LIKE '%.pdf'
                  ORDER BY u.upload_time DESC";
        
        $stmt = $conn->query($query);
        $uploads = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($uploads as $upload) {
            // Skip comparing with itself
            if ($upload['filename'] === $currentFilename && $upload['reg_no'] === $currentReg) {
                continue;
            }
            
            // Build the file path for this upload
            $regClean = str_replace('/', '', $upload['reg_no']);
            $uploadPath = __DIR__ . '/../student/uploads/' . $regClean . '/' . $upload['category_id'] . '/' . $upload['filename'];
            $realPath = realpath($uploadPath);
            
            if (!$realPath || !file_exists($realPath)) {
                continue; // Skip if file doesn't exist on disk
            }
            
            // Extract text from this upload
            $result = extractTextFromPdf($realPath);
            if (!$result || empty($result['full_text'])) {
                continue;
            }
            
            $otherText = $result['full_text'];
            $similarity = calculateSimilarity($currentText, $otherText);
            
            if ($similarity > 10) { // Only report matches above 10%
                $matches[] = [
                    'project_title' => $upload['project_title'],
                    'student_name' => $upload['student_name'],
                    'reg_no' => $upload['reg_no'],
                    'filename' => $upload['filename'],
                    'category' => $upload['category_name'] ?? 'Unknown',
                    'similarity' => $similarity
                ];
                $maxScore = max($maxScore, $similarity);
            }
        }
        
        // Sort by similarity descending
        usort($matches, function($a, $b) {
            return $b['similarity'] - $a['similarity'];
        });
        
    } catch (Exception $e) {
        error_log("AI Analyze: Database plagiarism check error: " . $e->getMessage());
    }
    
    return ['matches' => $matches, 'max_score' => $maxScore];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST)) {
        $_POST = json_decode(file_get_contents('php://input'), true) ?: [];
    }

    $filename = $_POST['file'] ?? '';
    $reg = $_POST['reg'] ?? '';
    $cat = $_POST['cat'] ?? '';

    if (empty($filename) || empty($reg) || empty($cat)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing file, reg, or cat parameters.']);
        exit;
    }

    // ===== 1. Locate the file =====
    $uploadDir = __DIR__ . '/../student/uploads/' . str_replace('/', '', $reg) . '/' . $cat . '/';
    $filepath = realpath($uploadDir . $filename);

    if (!$filepath || !file_exists($filepath)) {
        http_response_code(404);
        echo json_encode(['error' => 'File not found on server at: ' . $uploadDir . $filename]);
        exit;
    }

    // ===== 2. Extract text from PDF =====
    $extractResult = extractTextFromPdf($filepath);

    if (!$extractResult) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to extract text from PDF.']);
        exit;
    }

    $ocrText = $extractResult['ocr_text'] ?? '';
    $fullText = $extractResult['full_text'] ?? $ocrText;

    if (strlen(trim($fullText)) < 30) {
        echo json_encode([
            'success' => true,
            'ocr_text' => $ocrText ?: '(No text could be extracted from this PDF)',
            'plagiarism_score' => 0,
            'feasibility_report' => 'Could not extract enough text from the PDF to perform analysis. The file might be a scanned image without a text layer.',
            'is_good_topic' => false,
            'db_matches' => []
        ]);
        exit;
    }

    // ===== 3. Check plagiarism against database uploads =====
    $dbPlagiarism = checkDatabasePlagiarism($fullText, $filename, $reg);
    $dbMatches = $dbPlagiarism['matches'];
    $dbMaxScore = $dbPlagiarism['max_score'];

    // ===== 4. Send extracted text to Gemini API =====
    $geminiSuccess = false;
    $aiPlagiarismScore = 0;
    $feasibilityReport = '';
    $isGoodTopic = false;

    if (!empty($geminiApiKey)) {
        $prompt = "You are an expert academic project reviewer for Final Year Projects (FYP) in a university Computer Science department.

I will give you the extracted text content from a student's uploaded document. Please analyze it and provide:

1. **Feasibility Analysis**: Is this project topic feasible for a final year student? Consider technical complexity, scope, available tools/technologies, and time constraints (typically 6-8 months). Give a clear verdict.

2. **Originality/Plagiarism Assessment**: Based on the content, does this appear to be original work or does it seem like it was copied from common online sources, templates, or existing projects? Estimate a plagiarism likelihood percentage (0-100%).

3. **Overall Verdict**: Is this a GOOD topic or NOT? Give a one-line summary.

IMPORTANT: Respond ONLY in this exact JSON format (no markdown, no code blocks, just raw JSON):
{
  \"feasibility_report\": \"Your detailed feasibility analysis here\",
  \"plagiarism_score\": 15,
  \"is_good_topic\": true,
  \"verdict\": \"One line summary\"
}

Here is the student's document text:
---
" . substr($fullText, 0, 3000) . "
---";

        // Try multiple models with retry delays
        $models = ['gemini-2.0-flash-lite', 'gemini-1.5-flash', 'gemini-2.0-flash'];
        $response = '';
        $httpCode = 0;
        $curlError = '';

        foreach ($models as $modelIndex => $model) {
            $geminiUrl = "https://generativelanguage.googleapis.com/v1beta/models/" . $model . ":generateContent?key=" . $geminiApiKey;

            $payload = json_encode([
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 1024
                ]
            ]);

            $ch = curl_init($geminiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_TIMEOUT, 45);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            error_log("AI Analyze: Gemini model=$model httpCode=$httpCode curlError=$curlError");

            if ($httpCode === 200) {
                $geminiSuccess = true;
                error_log("AI Analyze: Gemini SUCCESS with model=$model");
                break;
            }

            // Log the error response for debugging
            if ($response) {
                $errBody = json_decode($response, true);
                $errMsg = $errBody['error']['message'] ?? 'Unknown error';
                error_log("AI Analyze: Gemini model=$model error: $errMsg");
            }

            // Wait 2 seconds before trying next model (helps with rate limits)
            if ($modelIndex < count($models) - 1) {
                sleep(2);
            }
        }

        // Parse Gemini response if successful
        if ($geminiSuccess && $response) {
            $geminiResponse = json_decode($response, true);
            $aiText = $geminiResponse['candidates'][0]['content']['parts'][0]['text'] ?? '';

            // Clean up: remove markdown code fences if present
            $aiText = trim($aiText);
            $aiText = preg_replace('/^```json\s*/i', '', $aiText);
            $aiText = preg_replace('/```\s*$/', '', $aiText);
            $aiText = trim($aiText);

            $aiResult = json_decode($aiText, true);

            if ($aiResult && isset($aiResult['feasibility_report'])) {
                $feasibilityReport = "🤖 Gemini AI Analysis\n\n" . $aiResult['feasibility_report'] . "\n\n📌 Verdict: " . ($aiResult['verdict'] ?? '');
                $aiPlagiarismScore = (int)($aiResult['plagiarism_score'] ?? 0);
                $isGoodTopic = (bool)($aiResult['is_good_topic'] ?? false);
            } else {
                // Gemini responded but not in expected JSON
                $feasibilityReport = "🤖 Gemini AI Analysis\n\n" . ($aiText ?: 'AI analysis did not return a structured result.');
            }
        }
    }

    // ===== 5. Fallback to built-in analysis if Gemini failed =====
    if (empty($feasibilityReport)) {
        $wordCount = str_word_count($fullText);
        $sentences = preg_split('/[.!?]+/', $fullText, -1, PREG_SPLIT_NO_EMPTY);
        $sentenceCount = count($sentences);
        $textLower = strtolower($fullText);

        $structureKeywords = ['abstract', 'introduction', 'objective', 'methodology', 'scope', 
                              'literature review', 'conclusion', 'implementation', 'testing', 
                              'requirement', 'architecture', 'design', 'module', 'system'];
        $foundStructure = [];
        foreach ($structureKeywords as $kw) {
            if (strpos($textLower, $kw) !== false) {
                $foundStructure[] = ucfirst($kw);
            }
        }

        $techKeywords = ['database', 'api', 'server', 'client', 'frontend', 'backend', 'algorithm',
                         'machine learning', 'web', 'mobile', 'android', 'ios', 'cloud', 'security',
                         'authentication', 'framework', 'react', 'php', 'python', 'java', 'flutter',
                         'html', 'css', 'javascript', 'sql', 'mongodb', 'firebase', 'node'];
        $foundTech = [];
        foreach ($techKeywords as $kw) {
            if (strpos($textLower, $kw) !== false) {
                $foundTech[] = ucfirst($kw);
            }
        }

        $score = 0;
        $score += min($wordCount / 100, 30);
        $score += count($foundStructure) * 5;
        $score += count($foundTech) * 3;
        $score = min($score, 100);

        $isGoodTopic = $score >= 40;

        $feasibilityReport = "📊 Built-in Analysis (Gemini AI unavailable)\n\n";
        $feasibilityReport .= "📝 Document Statistics:\n";
        $feasibilityReport .= "• Word Count: $wordCount words\n";
        $feasibilityReport .= "• Sentences: $sentenceCount\n\n";

        if (count($foundStructure) > 0) {
            $feasibilityReport .= "✅ Structural Sections Found: " . implode(', ', $foundStructure) . "\n";
        } else {
            $feasibilityReport .= "⚠️ No standard project structure detected\n";
        }

        if (count($foundTech) > 0) {
            $feasibilityReport .= "🔧 Technologies Mentioned: " . implode(', ', $foundTech) . "\n\n";
        }

        if ($wordCount < 200) {
            $feasibilityReport .= "⚠️ The document is very short. A good proposal should have at least 500+ words.\n";
        }

        $feasibilityReport .= "\n📌 Verdict: " . ($isGoodTopic ? "This topic appears FEASIBLE based on document structure and content." 
                                                : "This topic needs MORE DETAIL to be considered feasible.");

        // Built-in plagiarism estimate (only used if Gemini failed)
        $aiPlagiarismScore = max(5, min(35, 40 - count($foundStructure) * 3 - count($foundTech) * 2));
    }

    // ===== 6. Combine plagiarism scores =====
    // The final plagiarism score is the maximum of AI estimate and database match
    $finalPlagiarismScore = max($aiPlagiarismScore, $dbMaxScore);

    // Add database match info to feasibility report if matches found
    if (count($dbMatches) > 0) {
        $feasibilityReport .= "\n\n📋 Database Similarity Matches Found:\n";
        foreach (array_slice($dbMatches, 0, 5) as $match) {
            $flag = $match['similarity'] >= 70 ? "🚨" : ($match['similarity'] >= 40 ? "⚠️" : "ℹ️");
            $feasibilityReport .= "$flag " . $match['project_title'] . " by " . $match['student_name'] . " (" . $match['reg_no'] . ") — " . $match['similarity'] . "% similar\n";
        }
    }

    // ===== 7. Return response =====
    echo json_encode([
        'success' => true,
        'ocr_text' => $ocrText,
        'plagiarism_score' => $finalPlagiarismScore,
        'feasibility_report' => $feasibilityReport,
        'is_good_topic' => $isGoodTopic,
        'db_matches' => $dbMatches
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed.']);
