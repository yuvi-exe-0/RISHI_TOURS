<?php
/**
 * Database Helper Functions
 * Rishi Tours & Travels
 */

// Prevent direct access
if (!defined('RISHI_TOURS')) {
    die('Direct access not permitted');
}

/**
 * Get database connection using PDO
 * @return PDO Database connection object
 */
function get_db_connection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            if (ENVIRONMENT === 'development') {
                die("Database Connection Error: " . $e->getMessage());
            } else {
                error_log("Database Connection Error: " . $e->getMessage());
                die("Unable to connect to database. Please try again later.");
            }
        }
    }
    
    return $pdo;
}

/**
 * Execute a SELECT query and return all results
 * @param string $query SQL query
 * @param array $params Parameters for prepared statement
 * @return array Array of results
 */
function db_select($query, $params = []) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("DB Select Error: " . $e->getMessage());
        return [];
    }
}

/**
 * Execute a SELECT query and return single row
 * @param string $query SQL query
 * @param array $params Parameters for prepared statement
 * @return array|null Single row or null
 */
function db_select_one($query, $params = []) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result !== false ? $result : null;
    } catch (PDOException $e) {
        error_log("DB Select One Error: " . $e->getMessage());
        return null;
    }
}

/**
 * Execute INSERT query and return last insert ID
 * @param string $query SQL query
 * @param array $params Parameters for prepared statement
 * @return int|false Last insert ID or false on failure
 */
function db_insert($query, $params = []) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare($query);
        $result = $stmt->execute($params);
        return $result ? $db->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("DB Insert Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Execute UPDATE or DELETE query
 * @param string $query SQL query
 * @param array $params Parameters for prepared statement
 * @return int|false Number of affected rows or false on failure
 */
function db_execute($query, $params = []) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        return $stmt->rowCount();
    } catch (PDOException $e) {
        error_log("DB Execute Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get count from a query
 * @param string $query SQL query
 * @param array $params Parameters for prepared statement
 * @return int Count
 */
function db_count($query, $params = []) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("DB Count Error: " . $e->getMessage());
        return 0;
    }
}

/**
 * Begin database transaction
 */
function db_begin_transaction() {
    try {
        $db = get_db_connection();
        return $db->beginTransaction();
    } catch (PDOException $e) {
        error_log("DB Begin Transaction Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Commit database transaction
 */
function db_commit() {
    try {
        $db = get_db_connection();
        return $db->commit();
    } catch (PDOException $e) {
        error_log("DB Commit Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Rollback database transaction
 */
function db_rollback() {
    try {
        $db = get_db_connection();
        return $db->rollBack();
    } catch (PDOException $e) {
        error_log("DB Rollback Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if record exists
 * @param string $table Table name
 * @param string $column Column name
 * @param mixed $value Value to check
 * @return bool True if exists
 */
function db_exists($table, $column, $value) {
    $query = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ? AND deleted_at IS NULL LIMIT 1";
    return db_count($query, [$value]) > 0;
}

/**
 * Get pagination data
 * @param string $table Table name
 * @param int $page Current page
 * @param int $items_per_page Items per page
 * @param string $where WHERE clause (optional)
 * @param array $params Params for WHERE clause
 * @return array Pagination data
 */
function get_pagination($table, $page = 1, $items_per_page = ITEMS_PER_PAGE, $where = '', $params = []) {
    $page = max(1, (int)$page);
    $offset = ($page - 1) * $items_per_page;
    
    $count_query = "SELECT COUNT(*) FROM {$table}";
    if ($where) {
        $count_query .= " WHERE {$where}";
    }
    
    $total_items = db_count($count_query, $params);
    $total_pages = ceil($total_items / $items_per_page);
    
    return [
        'current_page' => $page,
        'items_per_page' => $items_per_page,
        'total_items' => $total_items,
        'total_pages' => $total_pages,
        'offset' => $offset,
        'has_prev' => $page > 1,
        'has_next' => $page < $total_pages,
    ];
}
