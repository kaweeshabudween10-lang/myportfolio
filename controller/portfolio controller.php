<?php
require_once 'config/database.php';
require_once 'models/ContactModel.php';

class PortfolioController {
    public function index() {
        $errors = [];
        $successMessage = "";
        $oldData = [];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $email = trim($_POST['email'] ?? '');

            // Retain values if data entry corrections are needed
            $oldData = [
                'first_name' => $firstName, 
                'last_name' => $lastName, 
                'telephone' => $telephone, 
                'email' => $email
            ];

            // Perform Data Validation Checks
            if (empty($firstName)) {
                $errors['first_name'] = "First name field is required.";
            }
            if (empty($lastName)) {
                $errors['last_name'] = "Last name field is required.";
            }
            if (empty($telephone)) {
                $errors['telephone'] = "Telephone number field is required.";
            } elseif (!preg_match('/^[0-9\-\+\s]{7,15}$/', $telephone)) {
                $errors['telephone'] = "Please provide a valid phone formatting.";
            }
            if (empty($email)) {
                $errors['email'] = "Email space is required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Please provide a valid email format.";
            }

            if (empty($errors)) {
                $database = new Database();
                $db = $database->getConnection();
                $contactModel = new ContactModel($db);

                if ($contactModel->saveContact($firstName, $lastName, $telephone, $email)) {
                    $successMessage = "Success! Your inquiry has been sent to my database.";
                    $oldData = []; 
                } else {
                    $errors['global'] = "An operational error occurred. Please try again later.";
                }
            }
        }

        require_once 'views/portfolio_view.php';
    }
}