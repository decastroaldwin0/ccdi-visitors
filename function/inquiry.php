<?php
require_once __DIR__ . '/connectdb.php';

// Get all inquiries
function getAllInquiries(){
    $conn = Connect();
    $result = $conn->query("SELECT * FROM inquiries ORDER BY id ASC");
    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

// Search inquiries by name, school/office, or purpose
function findInquiries($search){
    $conn = Connect();
    $sql = "SELECT * FROM inquiries 
            WHERE last_name LIKE '%$search%' 
            OR first_name LIKE '%$search%' 
            OR school_office_name LIKE '%$search%' 
            OR purpose LIKE '%$search%'";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

// Add new inquiry
function addInquiry($last_name, $first_name, $contact_number, $address, $school_office_name, $purpose, $inquiry_date){
    $conn = Connect();

    // Use prepared statement for security
    $stmt = $conn->prepare("INSERT INTO inquiries 
        (last_name, first_name, contact_number, address, school_office_name, purpose, inquiry_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        $conn->close();
        return false;
    }

    $stmt->bind_param("sssssss", $last_name, $first_name, $contact_number, $address, $school_office_name, $purpose, $inquiry_date);
    $success = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $success;
}
function getInquiryById($id){
    $conn = Connect();
    $stmt = $conn->prepare("SELECT * FROM inquiries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $data;
}

function updateInquiry($id, $inquiry_date, $last_name, $first_name, $contact_number, $address, $school_office_name, $purpose){
    $conn = Connect();
    $stmt = $conn->prepare("UPDATE inquiries 
        SET inquiry_date=?, last_name=?, first_name=?, contact_number=?, address=?, school_office_name=?, purpose=? 
        WHERE id=?");
    $stmt->bind_param("sssssssi", $inquiry_date, $last_name, $first_name, $contact_number, $address, $school_office_name, $purpose, $id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}
// Delete inquiry by ID
function deleteInquiry($id){
    $conn = Connect();
    $stmt = $conn->prepare("DELETE FROM inquiries WHERE id = ?");
    if ($stmt === false) {
        $conn->close();
        return false;
    }
    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}
?>