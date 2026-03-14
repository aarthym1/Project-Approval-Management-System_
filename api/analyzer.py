import sys
import json
import os
from pypdf import PdfReader  # type: ignore


def extract_text_from_pdf(filepath):
    """Extract text from a PDF file."""
    text = ""
    try:
        with open(filepath, 'rb') as file:
            reader = PdfReader(file)
            for page in reader.pages:
                page_text = page.extract_text()
                if page_text:
                    text += page_text + "\n"
    except Exception as e:
        return None, str(e)
    return text.strip(), None


if __name__ == '__main__':
    if len(sys.argv) < 2:
        print(json.dumps({'error': 'No filepath provided'}))
        sys.exit(1)

    filepath = sys.argv[1]

    if not os.path.exists(filepath):
        print(json.dumps({'error': 'File not found: ' + filepath}))
        sys.exit(1)

    text, err = extract_text_from_pdf(filepath)

    if err:
        print(json.dumps({'error': 'PDF error: ' + err}))
        sys.exit(1)

    # Return extracted text for display and analysis
    if text is None:
        text = ""
    snippet = text[:3000] + "..." if len(text) > 3000 else text  # type: ignore

    print(json.dumps({
        'success': True,
        'ocr_text': snippet,
        'full_text': text[:3000]  # type: ignore
    }))
