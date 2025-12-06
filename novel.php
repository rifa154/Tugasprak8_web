<?php
require_once 'database.php';

class Novel extends Database
{
    public function getAll()
    {
        $sql = "SELECT * FROM novels";
        return $this->mysqli->query($sql);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM novels WHERE id = $id";
        return $this->mysqli->query($sql)->fetch_assoc();
    }

    public function create($judul, $penulis, $genre, $deskripsi, $cover)
    {
        $sql = "INSERT INTO novels (judul, penulis, genre, deskripsi, cover)
                VALUES ('$judul', '$penulis', '$genre', '$deskripsi', '$cover')";
        return $this->mysqli->query($sql);
    }

    public function update($id, $judul, $penulis, $genre, $deskripsi)
    {
        $sql = "UPDATE novels SET 
                judul='$judul',
                penulis='$penulis',
                genre='$genre',
                deskripsi='$deskripsi'
                WHERE id=$id";
        return $this->mysqli->query($sql);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM novels WHERE id=$id";
        return $this->mysqli->query($sql);
    }
}
