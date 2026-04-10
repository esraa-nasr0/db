<?php

namespace Mvc\Backend2026;
use mysqli;

interface dbContract
{
    public function insert($data);
    public function select($columns = '*');
    public function update($data);
    public function delete();
    public function excute();
}

class db implements dbContract
{
    private $connction;
    private $table;
    private $sql;

    public function __construct($table, $host, $user, $password, $db)
    {
        $this->table = $table;
        $this->connction = new mysqli($host, $user, $password, $db);
        if ($this->connction->connect_error) {
            die("Connection failed: " . $this->connction->connect_error);
        }
    }

    public function insert($data)
    {
        $columns = implode(", ", array_keys($data));
        $values = implode("', '", array_values($data));
        $this->sql = "INSERT INTO $this->table ($columns) VALUES ('$values')";
        return $this;
    }

    public function select($columns = '*')
    {
        $this->sql = "SELECT $columns FROM $this->table";
        return $this;
    }

    public function update($data)
    {
        $set = "";
        foreach ($data as $column => $value) {
            $set .= "$column='$value', ";
        }
        $set = rtrim($set, ", ");
        $this->sql = "UPDATE $this->table SET $set";
        return $this;
    }

    public function delete()
    {
        $this->sql = "DELETE FROM $this->table";
        return $this;
    }

    public function innerJoin($table, $firstColumn, $operator, $secondColumn)
    {
        $this->sql .= " INNER JOIN $table ON $firstColumn $operator $secondColumn";
        return $this;
    }

    public function leftJoin($table, $firstColumn, $operator, $secondColumn)
    {
        $this->sql .= " LEFT JOIN $table ON $firstColumn $operator $secondColumn";
        return $this;
    }

    public function rightJoin($table, $firstColumn, $operator, $secondColumn)
    {
        $this->sql .= " RIGHT JOIN $table ON $firstColumn $operator $secondColumn";
        return $this;
    }

    public function excute()
    {
        if ($this->connction->query($this->sql) === TRUE) {
            echo "Query executed successfully";
        } else {
            echo "Error executing query: " . $this->connction->error;
        }
    }

    public function  all()
    {
        $result = $this->connction->query($this->sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "id: " . $row["id"] .
                    " - Name: " . $row["name"] .
                    " - Category: " . $row["category_id"] . "<br>";
            }
        } else {
            echo "0 results";
        }
    }

    public function where($column, $operator, $value)
    {
        $this->sql .= " WHERE $column $operator '$value'";
        return $this;
    }
}
