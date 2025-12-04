<?php
require_once __DIR__ . '/connectdb.php';

function addVisitor($last_name, $first_name, $contact_number, $address, $school_office_name, $purpose, $visit_date) {
    $conn = Connect();

    // Format date to YYYY-MM-DD
    $formatted_date = date('Y-m-d', strtotime($visit_date));

    $query = "INSERT INTO visitors 
                (last_name, first_name, contact_number, address, school_office_name, purpose, visit_date)
              VALUES 
                ('$last_name', '$first_name', '$contact_number', '$address', '$school_office_name', '$purpose', '$formatted_date')";

    $result = $conn->query($query);
    $conn->close();

    return $result ? true : false;
}

function getAllVisitors() {
    $conn = Connect();
    $sql = "SELECT * FROM visitors ORDER BY visit_date ASC, id ASC";
    $result = $conn->query($sql);
    $visitors = [];
    if ($result) {
        $visitors = $result->fetch_all(MYSQLI_ASSOC);
    }
    $conn->close();
    return $visitors;
}

function findVisitors($search) {
    $conn = Connect();
    $searchTerm = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM visitors 
        WHERE first_name LIKE ? 
           OR last_name LIKE ? 
           OR school_office_name LIKE ? 
        ORDER BY visit_date ASC, id ASC");
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $visitors = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $visitors;
}

function deleteVisitor($id) {
    $conn = Connect();
    $stmt = $conn->prepare("DELETE FROM visitors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

function updateVisitor($id, $last_name, $first_name, $contact_number, $address, $school_office_name, $purpose, $visit_date) {
    $conn = Connect();
    $formatted_date = date('Y-m-d', strtotime($visit_date));

    $stmt = $conn->prepare("UPDATE visitors SET 
        last_name = ?, 
        first_name = ?, 
        contact_number = ?, 
        address = ?, 
        school_office_name = ?, 
        purpose = ?, 
        visit_date = ?
        WHERE id = ?");
    $stmt->bind_param("sssssssi", $last_name, $first_name, $contact_number, $address, $school_office_name, $purpose, $formatted_date, $id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}
?>