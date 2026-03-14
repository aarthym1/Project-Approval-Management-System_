<?php
/**
 * class for database connection using PDO
 */
class Database{
	// database host
	public static $conn;

    /**
     * @return PDO
     */
    public static function getInstance(){
		if (!isset(self::$conn)) {
			try {
				$ini_path = __DIR__ . '/app.ini';
				if (!file_exists($ini_path)) {
					throw new Exception("INI file not found: " . $ini_path);
				}
				
				$ini = parse_ini_file($ini_path, true);
				if ($ini === false) {
					throw new Exception("Could not parse ini file: " . $ini_path);
				}
				
				$config = isset($ini['database']) ? $ini['database'] : $ini;
				
				$host = trim($config['host']);
				$db_name = trim($config['db_name']);
				$db_user = trim($config['db_user']);
				$db_password = trim($config['db_password']);
				$port = isset($config['port']) ? trim($config['port']) : 3306;
				
				$dsn = 'mysql:host=' . $host . ';dbname=' . $db_name . ';port=' . $port;
	        	self::$conn = new PDO($dsn, $db_user, $db_password);
	        	self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	        	self::$conn->exec('set names utf8');
	        } catch (PDOException $e) {
	        	error_log('PDO Connection error: ' . $e->getMessage());
	        	die('Connection error: Database ' . (isset($db_name) ? $db_name : 'unknown') . ' - ' . $e->getMessage());
	        } catch (Exception $e) {
	        	error_log('Database Error: ' . $e->getMessage());
	        	die('Error: ' . $e->getMessage());
	        }
		}
        return self::$conn;
	}

    /**
     * @param $str string
     * @return string
     */
    public static function clean($str){
		$str = trim($str);
		$str = htmlspecialchars($str);
		$str = strip_tags($str);
		return $str;
	}
}
