<?php
require_once __DIR__ . '/connectdb.php';

// Add new examinee
function addExaminee($exam_date, $first_name, $last_name, $contact_number, $address, $school_name, $purpose){
    $conn = Connect();

    $stmt = $conn->prepare("INSERT INTO examinees (exam_date, first_name, last_name, contact_number, address, school_name, purpose) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $exam_date, $first_name, $last_name, $contact_number, $address, $school_name, $purpose);

    $result = $stmt->execute();
    $stmt->close();
    $conn->close();

    return $result ? true : false;
}

// Update examinee by ID
function updateExaminee($id, $exam_date, $first_name, $last_name, $contact_number, $address, $school_name, $purpose){
    $conn = Connect();

    $stmt = $conn->prepare("UPDATE examinees 
                            SET exam_date = ?, first_name = ?, last_name = ?, contact_number = ?, address = ?, school_name = ?, purpose = ? 
                            WHERE id = ?");
    $stmt->bind_param("sssssssi", $exam_date, $first_name, $last_name, $contact_number, $address, $school_name, $purpose, $id);

    $result = $stmt->execute();
    $stmt->close();
    $conn->close();

    return $result ? true : false;
}

// Get single examinee by ID
function getExamineeById($id){
    $conn = Connect();
    $stmt = $conn->prepare("SELECT * FROM examinees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $examinee = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $examinee;
}

// Get all examinees
function getAllExaminees(){
    $conn = Connect();
    $result = $conn->query("SELECT * FROM examinees ORDER BY id ASC");
    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

// Search examinees by name, school, or purpose
function findExaminees($search){
    $conn = Connect();
    $sql = "SELECT * FROM examinees 
            WHERE last_name LIKE '%$search%' 
            OR first_name LIKE '%$search%' 
            OR school_name LIKE '%$search%' 
            OR purpose LIKE '%$search%'";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

// Delete examinee by ID
function deleteExaminee($id){
    $conn = Connect();
    $stmt = $conn->prepare("DELETE FROM examinees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result ? true : false;
}
?>