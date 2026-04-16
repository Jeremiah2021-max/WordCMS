<?php
/**
 * Upload Handler for Images and Videos
 * Handles file validation and processing
 */

class MediaUploadHandler {
    
    private $uploadDir = '../uploads/';
    private $imageDir = '../uploads/images/';
    private $videoDir = '../uploads/videos/';
    
    // File size limits
    private $imageSizeLimit = 5 * 1024 * 1024; // 5MB
    private $videoSizeLimit = 50 * 1024 * 1024; // 50MB
    
    // Allowed file types
    private $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private $allowedVideoTypes = ['video/mp4', 'video/mpeg', 'video/quicktime', 'video/webm'];
    
    public function __construct() {
        $this->createDirectories();
    }
    
    /**
     * Create upload directories if they don't exist
     */
    private function createDirectories() {
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
        if (!is_dir($this->imageDir)) {
            mkdir($this->imageDir, 0755, true);
        }
        if (!is_dir($this->videoDir)) {
            mkdir($this->videoDir, 0755, true);
        }
    }
    
    /**
     * Upload an image file
     * @param array $file - $_FILES array element
     * @return array - ['success' => bool, 'path' => string, 'error' => string]
     */
    public function uploadImage($file) {
        if (!isset($file['tmp_name'])) {
            return ['success' => false, 'error' => 'No file provided'];
        }
        
        // Check file size
        if ($file['size'] > $this->imageSizeLimit) {
            return ['success' => false, 'error' => 'Image size exceeds 5MB limit'];
        }
        
        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $this->allowedImageTypes)) {
            return ['success' => false, 'error' => 'Invalid image format. Allowed: JPG, PNG, GIF, WebP'];
        }
        
        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = uniqid('img_') . '.' . $ext;
        $uploadPath = $this->imageDir . $newFilename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return ['success' => true, 'path' => 'uploads/images/' . $newFilename];
        }
        
        return ['success' => false, 'error' => 'Failed to upload image'];
    }
    
    /**
     * Upload a video file
     * @param array $file - $_FILES array element
     * @return array - ['success' => bool, 'path' => string, 'error' => string]
     */
    public function uploadVideo($file) {
        if (!isset($file['tmp_name'])) {
            return ['success' => false, 'error' => 'No file provided'];
        }
        
        // Check file size
        if ($file['size'] > $this->videoSizeLimit) {
            return ['success' => false, 'error' => 'Video size exceeds 50MB limit'];
        }
        
        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $this->allowedVideoTypes)) {
            return ['success' => false, 'error' => 'Invalid video format. Allowed: MP4, MPEG, MOV, WebM'];
        }
        
        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = uniqid('vid_') . '.' . $ext;
        $uploadPath = $this->videoDir . $newFilename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return ['success' => true, 'path' => 'uploads/videos/' . $newFilename];
        }
        
        return ['success' => false, 'error' => 'Failed to upload video'];
    }
    
    /**
     * Delete a file
     * @param string $filePath - Path to the file
     * @return bool
     */
    public function deleteFile($filePath) {
        $fullPath = '../' . $filePath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        return false;
    }
}
?>
