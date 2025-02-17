<?php
class Database
{
    private $connection;

    public function __construct(
        $host = CONFIG['db_host'],
        $username = CONFIG['db_user'],
        $password = CONFIG['db_pass'],
        $database = CONFIG['db_name'],
    ){
        $this->connection = new mysqli($host, $username, $password, $database);

        if ($this->connection->connect_error) {
            die("Adatbázis kapcsolati hiba: " . $this->connection->connect_error);
        }

        $this->connection->set_charset("utf8mb4");
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->connection->prepare($sql);

        if ($stmt === false) {
            die("Hiba az SQL előkészítésekor: " . $this->connection->error);
        }

        if (!empty($params)) {
            $types = '';
            $bindParams = [];

            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } elseif (is_string($param)) {
                    $types .= 's';
                } else {
                    $types .= 'b';
                }

                $bindParams[] = $param;
            }

            array_unshift($bindParams, $types);
            call_user_func_array([$stmt, 'bind_param'], $this->refValues($bindParams));
        }

        $stmt->execute();

        $result = $stmt->get_result();

        return $result;
    }

    // Segédfüggvény a paraméterek kötéséhez
    private function refValues($arr)
    {
        $refs = [];

        foreach ($arr as $key => $value) {
            $refs[$key] = &$arr[$key];
        }

        return $refs;
    }

    public function close()
    {
        $this->connection->close();
    }

    public function __destruct()
    {
        $this->close();
    }
}
