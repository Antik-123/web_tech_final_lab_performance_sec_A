<?php

function createEmployer($conn, $data) {
    $name = mysqli_real_escape_string($conn, $data['name'] ?? '');
    $company = mysqli_real_escape_string($conn, $data['company'] ?? '');
    $contact = mysqli_real_escape_string($conn, $data['contact'] ?? '');
    $username = mysqli_real_escape_string($conn, $data['username'] ?? '');
    $password = mysqli_real_escape_string($conn, $data['password'] ?? '');
    $sql = "INSERT INTO employers (name, company, contact, username, password) VALUES ('$name', '$company', '$contact', '$username', '$password')";
    return mysqli_query($conn, $sql);
}

function readEmployers($conn, $keyword = "") {
    $kw = mysqli_real_escape_string($conn, "%$keyword%");
    $sql = "SELECT * FROM employers";
    if ($keyword !== "") {
        $sql .= " WHERE name LIKE '$kw' OR company LIKE '$kw'";
    }
    return mysqli_query($conn, $sql);
}

function updateEmployer($conn, $id, $data) {
    $id = (int)$id;
    $name = mysqli_real_escape_string($conn, $data['name'] ?? '');
    $company = mysqli_real_escape_string($conn, $data['company'] ?? '');
    $contact = mysqli_real_escape_string($conn, $data['contact'] ?? '');
    $username = mysqli_real_escape_string($conn, $data['username'] ?? '');
    $password = mysqli_real_escape_string($conn, $data['password'] ?? '');
    $sql = "UPDATE employers 
            SET name='$name', company='$company', contact='$contact',
                username='$username', password='$password' 
            WHERE id=$id";
    return mysqli_query($conn, $sql);
}

function deleteEmployer($conn, $id) {
    $id = (int)$id;
    $sql = "DELETE FROM employers WHERE id=$id";
    return mysqli_query($conn, $sql);
}
?>
