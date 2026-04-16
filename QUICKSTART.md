# Reach - Quick Start Guide

Get your Reach platform up and running in 5 minutes!

## 1. Download & Extract

Download the Reach project ZIP file and extract it to your desired location.

## 2. Database Setup (2 minutes)

### Using phpMyAdmin (Easiest)

1. Open phpMyAdmin in your browser
2. Click "New" to create a new database
3. Name it `reach_db`
4. Click "Create"
5. Select the new `reach_db` database
6. Click "Import" tab
7. Click "Choose File" and select `wordcms.sql`
8. Click "Import"

### Using Command Line

```bash
mysql -u root -p
CREATE DATABASE reach_db;
USE reach_db;
SOURCE /path/to/wordcms.sql;
```

## 3. Configure Database (1 minute)

Open `dbconfig.php` and update with your credentials:

```php
$host = 'localhost';
$db = 'reach_db';
$user = 'root';
$password = 'your_password';
```

## 4. Set Permissions (1 minute)

Make sure the uploads folder can store files:

### On Linux/Mac:
```bash
chmod 755 uploads/
chmod 755 uploads/images/
chmod 755 uploads/videos/
```

### On Windows:
- Right-click `uploads` folder
- Properties → Security → Edit
- Select your user
- Grant "Full Control"
- Click Apply

## 5. Start Local Server (1 minute)

### Option A: Built-in PHP Server
```bash
cd reach
php -S localhost:8000
```

Then visit: `http://localhost:8000`

### Option B: XAMPP/WAMP
- Start Apache and MySQL in XAMPP/WAMP
- Place `reach` folder in `htdocs` or `www`
- Visit: `http://localhost/reach`

## 6. Create Your Account

1. Click "Register"
2. Enter username and password
3. Click "Create Account"
4. Log in with your credentials

## 7. Create Your First Article

1. Click "Create Article" in dashboard
2. Enter title: "My First Article"
3. Enter some content
4. Upload an image (optional)
5. Click "Publish Article"
6. Done! Your article is live

## Features Overview

### Create Articles
- Write and publish articles instantly
- Add multiple images and videos
- Add descriptions to each media item

### Share & Interact
- Like other users' articles
- Click author names to see all their posts
- Build community through engagement

### Mobile-Friendly
- Works on phones and tablets
- Responsive design adapts to any screen
- Full functionality on mobile

### Dark Theme
- Easy on the eyes
- Modern black and fire orange design
- Perfect for content creators

## Common Tasks

### Upload Images
1. Click "Add Images"
2. Select image files (JPG, PNG, GIF, WebP)
3. Add descriptions (optional)
4. Files must be under 5MB each

### Upload Videos
1. Click "Add Videos"
2. Select video files (MP4, MPEG, MOV, WebM)
3. Add descriptions (optional)
4. Files must be under 50MB each

### Edit Article
1. Go to Dashboard
2. Find your article
3. Click "Edit"
4. Make changes
5. Update media as needed
6. Save changes

### View User Posts
1. On any article, click the author's orange name
2. See all posts by that user
3. Click any post to read full article

## Troubleshooting

### "Database connection failed"
- Check `dbconfig.php` credentials
- Verify database name is correct
- Ensure MySQL is running
- Test connection in phpMyAdmin

### "Can't upload images/videos"
- Check file size (images: 5MB max, videos: 50MB max)
- Verify file format is supported
- Check `uploads/` folder permissions
- Check available disk space

### "Articles not showing"
- Verify articles are published
- Check you're logged in
- Clear browser cache
- Verify database connection

### "Mobile site looks broken"
- Ensure viewport meta tag is in HTML head
- Clear browser cache
- Try different browser
- Check CSS file is loading

## Deploying to Live Server

Once you're happy with your local setup:

1. **Get hosting** with PHP and MySQL support
2. **Upload files** via FTP/SFTP
3. **Create database** on hosting provider
4. **Import schema** using hosting control panel
5. **Update config** with hosting credentials
6. **Set permissions** on uploads folder
7. **Test everything** before announcing

See `DEPLOYMENT.md` for detailed instructions.

## Next Steps

- Read `README.md` for full feature documentation
- Check `DEPLOYMENT.md` for live server setup
- Customize colors in `/assets/style.css`
- Invite friends to create accounts
- Build your community!

## Tips & Tricks

- Keep images under 2MB for faster loading
- Use MP4 format for best video compatibility
- Add engaging descriptions to media
- Interact with other users' content
- Promote your best articles

## Need Help?

1. Check the Troubleshooting section above
2. Review `README.md` for detailed info
3. Check browser console for errors (F12)
4. Verify all files uploaded correctly
5. Test database connection

---

**You're all set! Start creating content with Reach!**

Reach - Connect Through Content
