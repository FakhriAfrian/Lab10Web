<?php
/**
 * Class Database - koneksi MySQLi dan operasi data dengan prepared statement.
 * Fakhri Afrian - 312410074 - Praktikum 10
 */
class Database
{
    protected $conn;

    // Nama tabel dibatasi karena identifier tidak bisa dijadikan parameter.
    private const TABLES = ["users", "buku", "kategori", "artikel"];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    private function run($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params ? array_values($params) : null);
        return $stmt;
    }

    /** Banyak baris. */
    public function select($sql, array $params = [])
    {
        return $this->run($sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /** Satu baris, atau null. */
    public function first($sql, array $params = [])
    {
        return $this->select($sql, $params)[0] ?? null;
    }

    private function table($table)
    {
        if (!in_array($table, self::TABLES, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return "`$table`";
    }

    private function columns(array $data, $glue)
    {
        $parts = [];
        foreach (array_keys($data) as $col) {
            if (!preg_match('/^[a-z_]+$/', $col)) {
                throw new InvalidArgumentException("Nama kolom tidak valid.");
            }
            $parts[] = "`$col` = ?";
        }
        if (!$parts) {
            throw new InvalidArgumentException("Data/kondisi tidak boleh kosong.");
        }
        return implode($glue, $parts);
    }

    public function get($table, array $where)
    {
        $sql = "SELECT * FROM " . $this->table($table) . " WHERE " . $this->columns($where, " AND ") . " LIMIT 1";
        return $this->first($sql, $where);
    }

    public function insert($table, array $data)
    {
        $sql = "INSERT INTO " . $this->table($table) . " SET " . $this->columns($data, ", ");
        $this->run($sql, $data);
        return $this->conn->insert_id;
    }

    public function update($table, array $data, array $where)
    {
        $sql = "UPDATE " . $this->table($table) . " SET " . $this->columns($data, ", ")
            . " WHERE " . $this->columns($where, " AND ");
        return $this->run($sql, array_merge(array_values($data), array_values($where)))->affected_rows;
    }

    public function delete($table, array $where)
    {
        $sql = "DELETE FROM " . $this->table($table) . " WHERE " . $this->columns($where, " AND ");
        return $this->run($sql, $where)->affected_rows;
    }

    // ---- Method tabel users (Latihan 3) ----
    public function getAllUsers()
    {
        return $this->select("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function insertUser($nama, $email)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
            $stmt->bind_param("ss", $nama, $email);
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) { // mis. email sudah terdaftar
            error_log($e->getMessage());
            return false;
        }
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function close()
    {
        $this->conn->close();
    }
}
