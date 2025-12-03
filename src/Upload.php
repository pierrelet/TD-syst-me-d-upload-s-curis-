<?php

class Upload {
    private const MAX_FILE_SIZE = 1000000; // 1 Mo
    private const ALLOWED_EXTENSIONS = ['pdf'];
    private const ALLOWED_MIME_TYPES = ['application/pdf'];
    
    private string $uploadDirectory;
    
    public function __construct() {
        $this->uploadDirectory = __DIR__ . '/../uploads/';
    }
    
    public function upload(): bool {
        if (!$this->validateFormData()) {
            return false;
        }
        
        $file = $_FILES['cv'];
        $tmpPath = $file['tmp_name'];
        
        if (!$this->validateFileSize($tmpPath)) {
            return false;
        }
        
        if (!$this->validateFileType($file)) {
            return false;
        }
        
        $filename = $this->generateFilename();
        $destination = $this->uploadDirectory . $filename;
        
        if (!$this->saveFile($tmpPath, $destination)) {
            return false;
        }
        
        return true;
    }
    
    private function validateFormData(): bool {
        if (empty($_FILES['cv']) || empty($_POST['lastname']) || empty($_POST['firstname'])) {
            $_SESSION['message'] = 'Merci de remplir tous les champs';
            return false;
        }
        return true;
    }
    
    private function validateFileSize(string $tmpPath): bool {
        $fileSize = filesize($tmpPath);
        if ($fileSize > self::MAX_FILE_SIZE) {
            $_SESSION['message'] = 'Le fichier est trop volumineux (1Mo max)';
            return false;
        }
        return true;
    }
    
    private function validateFileType(array $file): bool {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($extension, self::ALLOWED_EXTENSIONS)) {
            $_SESSION['message'] = 'Le fichier doit être un PDF';
            return false;
        }
        
        $mimeType = mime_content_type($file['tmp_name']);
        if (!in_array($mimeType, self::ALLOWED_MIME_TYPES)) {
            $_SESSION['message'] = 'Le fichier doit être un PDF';
            return false;
        }
        
        return true;
    }
    
    private function generateFilename(): string {
        $lastname = $this->sanitizeName($_POST['lastname']);
        $firstname = $this->sanitizeName($_POST['firstname']);
        $uniqId = bin2hex(random_bytes(8));
        
        return sprintf('cv_%s_%s_%s.pdf', $lastname, $firstname, $uniqId);
    }
    
    private function sanitizeName(string $name): string {
        return preg_replace('/[^a-z]/i', '', $name);
    }
    
    private function saveFile(string $tmpPath, string $destination): bool {
        if (!move_uploaded_file($tmpPath, $destination)) {
            $_SESSION['message'] = 'Erreur lors de l\'upload du fichier';
            return false;
        }
        return true;
    }
}

