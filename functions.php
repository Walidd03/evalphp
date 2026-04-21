<?php

function getContacts($pdo) {
    // A compléter
    require 'config.php'; 
    $contacts = $pdo->prepare("SELECT * FROM contacts;");
      $contacts->execute();
      return $contacts->fetchAll(PDO::FETCH_ASSOC);
}

function getContact($pdo, $id) {
    // A compléter
    $contacts = $pdo->prepare("SELECT name, id FROM contacts;");
      $contacts->execute();
      return $contacts->fetchAll(PDO::FETCH_ASSOC);
}

function addContact($pdo, $data) {
    // A compléter
    $contacts = $pdo->prepare("CREATE TABLE contacts(id INT, name VARCHAR, email VARCHAR, created_at DATETIME)");
        $contacts = $pdo->prepare("INSERT INTO contacts (id, nom, date) VALUES (?,?,?)");
        $contacts->execute(['1', 'james','2025']);
}

function updateContact($pdo, $id, $data) {
    // A compléter
}

function deleteContact($pdo, $id) {
    // A compléter
     $contacts = $pdo->prepare("DELETE FROM contacts WHERE id = 1;");
     $contacts->execute();
}

// TOKEN
function generateToken() {
    // A compléter
    $caracteres = 'azertyuiopqsdfghjklmwxcvbn1234567890AZERTYUIOPQSDFGHJKLMWXCVBN';
    $lenght = $longeur(16,25);
    $token = '';
    $_SESSION['token'] = $token;
    return $token;


}

function verifyToken($token) {
    // A compléter
    if($token === $_SESSION['token'])
        {
        return true;
    }
    else
    {
        return false;
    }

}
?>