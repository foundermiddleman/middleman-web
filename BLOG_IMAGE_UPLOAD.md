# Blog Image Upload System

## ✅ What's New

### 1. **Image Upload Functionality**
- Upload images directly from the blog editor
- Support for JPG, PNG, GIF, and WebP formats
- Maximum file size: 5MB
- Automatic file validation and error handling

### 2. **Files Created**

#### `/admin/upload_image.php`
- Handles image uploads via AJAX
- Validates file type and size
- Generates unique filenames
- Returns JSON response with image URL

#### `/uploads/blog/`
- Directory for storing uploaded blog images
- Automatically created with proper permissions
- Git-ignored (keeps structure, not files)

### 3. **Updated Files**

#### `/admin/blogs.php`
- Replaced URL input with file upload widget
- Added image preview functionality
- Shows thumbnail in blog listing table
- Upload/remove image controls

## 🎯 How to Use

### Creating a Blog Post with Image:

1. Go to **Admin Panel** → **Blog Management**
2. Click **Add New Post**
3. Fill in the blog details
4. Click **Choose Image** in the Featured Image section
5. Select an image from your computer
6. Image will automatically upload and show preview
7. Save the blog post

### Image Features:

- **Preview**: See uploaded image before saving
- **Replace**: Click "Change Image" to upload a different one
- **Remove**: Click "Remove Image" to delete the current image
- **Thumbnail**: View image thumbnails in the blog list

### Supported Formats:
- JPEG / JPG
- PNG
- GIF
- WebP

### File Size Limit:
- Maximum: 5MB per image

## 📂 Directory Structure

```
middleman/
├── admin/
│   ├── blogs.php (updated with upload UI)
│   └── upload_image.php (new - handles uploads)
├── uploads/
│   ├── .gitignore
│   └── blog/
│       └── .gitkeep
└── BLOG_IMAGE_UPLOAD.md (this file)
```

## 🔒 Security

- File type validation (only images allowed)
- File size limit (5MB max)
- Unique filename generation (prevents conflicts)
- Authentication required (admin only)
- Proper error handling

## 🚀 Usage URLs

- **Admin Blog Management**: http://localhost/middleman/admin/blogs.php
- **Upload Handler**: http://localhost/middleman/admin/upload_image.php (AJAX only)
- **Uploaded Images**: http://localhost/middleman/uploads/blog/[filename]

## 📝 Notes

- Images are stored in `/uploads/blog/`
- Filenames are auto-generated: `[unique_id]_[timestamp].[ext]`
- Old images are NOT automatically deleted when replaced
- You can manually clean up unused images from the uploads folder
