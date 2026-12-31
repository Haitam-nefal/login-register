<?php
class Database
{
    private string $servername = "localhost";
    private string $dbname = "authsystem";
    private string $username = "root";
    private string $password = "";

    private PDO $conn;

    public function __construct()
    {
        $this->connect();
    }

    private function connect()
    {
        try {
            $this->conn = new PDO("mysql:host={$this->servername};dbname={$this->dbname}", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            exit("Database connection failed !" . $e->getMessage());
        }
    }

    public function createUser(string $firstName, string $lastName, string $email, string $password)
    {
        try {
            $sql = "INSERT INTO users (firstName, lastName, email, password) VALUES
            (:firstName, :lastName, :email, :password)";

            $hash_password = password_hash($password, PASSWORD_DEFAULT, ['cost' => 10]);

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':firstName', $firstName, PDO::PARAM_STR);
            $stmt->bindValue(':lastName', $lastName, PDO::PARAM_STR);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->bindValue(':password', $hash_password, PDO::PARAM_STR);

            $stmt->execute();
        } catch (PDOException $e) {

        }
    }

    public function Login($email, $password)
    {
        try {
            $user = $this->getUserByEmail($email);
            if (!$user && !password_verify($password, $user['password'])) {
                return false;
            }
            return $user;
        } catch (PDOException $e) {

        }
    }

    public function getUserByEmail($email)
    {
        $sql = "SELECT firstName, lastName, email, password FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
}