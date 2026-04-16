# Reach - Deployment Checklist

## Pre-Deployment

- [ ] Test all features locally (create article, upload media, like, user profiles)
- [ ] Verify mobile responsiveness on actual devices
- [ ] Test on different browsers (Chrome, Firefox, Safari, Edge)
- [ ] Check all file uploads work correctly
- [ ] Test user registration and login
- [ ] Verify database backups are available

## Server Requirements

- [ ] PHP 7.4 or higher installed
- [ ] MySQL/MariaDB 5.7 or higher
- [ ] Apache/Nginx web server
- [ ] 100MB disk space minimum
- [ ] Write permissions for `/uploads` directory

## Database Setup

- [ ] Create new MySQL database
- [ ] Create database user with full privileges
- [ ] Import `wordcms.sql` schema
- [ ] Test database connection
- [ ] Verify all tables created successfully

## File Upload

- [ ] Upload all project files via FTP/SFTP
- [ ] Create `/uploads` directory
- [ ] Create `/uploads/images` subdirectory
- [ ] Create `/uploads/videos` subdirectory
- [ ] Verify directory structure matches

## Configuration

- [ ] Update `dbconfig.php` with production database credentials
- [ ] Set correct database host/port if needed
- [ ] Update file paths if not in web root
- [ ] Test database connection

## Permissions Setup

```bash
# Set correct permissions
chmod 755 uploads/
chmod 755 uploads/images/
chmod 755 uploads/videos/
chmod 644 *.php
chmod 644 assets/*.css
```

- [ ] Directory permissions set to 755
- [ ] File permissions set to 644
- [ ] Owner set correctly (usually `www-data` or `apache`)

## Security Checklist

- [ ] Update default database credentials
- [ ] Disable PHP error display in production (php.ini)
- [ ] Enable HTTPS/SSL certificate
- [ ] Set strong session timeout
- [ ] Disable directory listing
- [ ] Add `.htaccess` protection if needed

## Testing Post-Deployment

- [ ] Access home page without errors
- [ ] Create new user account
- [ ] Log in successfully
- [ ] Create article with title and content
- [ ] Upload images (test multiple formats)
- [ ] Upload videos (test multiple formats)
- [ ] Add descriptions to media
- [ ] Like an article
- [ ] Click author name to view user posts
- [ ] Edit article (change content, add/remove media)
- [ ] Delete article
- [ ] Verify responsive design on mobile
- [ ] Test logout functionality

## Performance Optimization

- [ ] Enable gzip compression in web server
- [ ] Set appropriate cache headers
- [ ] Minify CSS if using production
- [ ] Optimize database queries if needed
- [ ] Monitor upload directory size

## Backup & Recovery

- [ ] Set up automated database backups
- [ ] Backup configuration files
- [ ] Keep copy of uploaded media files
- [ ] Document backup restore procedure
- [ ] Test backup restoration monthly

## Monitoring

- [ ] Set up error logging
- [ ] Monitor disk usage
- [ ] Track upload directory growth
- [ ] Monitor database size
- [ ] Check server uptime regularly

## Domain & DNS

- [ ] Register domain name
- [ ] Point DNS to server IP
- [ ] Wait for DNS propagation (up to 48 hours)
- [ ] Test domain resolution
- [ ] Set up SSL certificate
- [ ] Configure HTTPS redirect

## Final Checks

- [ ] Verify all features working in production
- [ ] Check mobile responsiveness with real devices
- [ ] Test with slow internet connection
- [ ] Verify error handling works properly
- [ ] Confirm backup procedures working
- [ ] Document all configuration changes
- [ ] Create user documentation
- [ ] Set up support/contact page

## Launch Day

- [ ] Final backup before launch
- [ ] Announce site launch
- [ ] Monitor for errors
- [ ] Be ready to rollback if needed
- [ ] Gather initial user feedback

## Post-Launch

- [ ] Monitor server logs regularly
- [ ] Track database backups
- [ ] Update security patches promptly
- [ ] Clean up old uploaded files periodically
- [ ] Maintain user support

---

## Quick Deployment Commands

### For Shared Hosting

```bash
# SSH into your server
ssh user@yourhost.com

# Navigate to web root
cd public_html

# Upload via git (if available)
git clone your-repo-url reach

# Or use FTP to upload files manually

# Set permissions
chmod 755 reach/uploads
chmod 755 reach/uploads/images
chmod 755 reach/uploads/videos

# Create database and import schema
mysql -u dbuser -p dbname < reach/wordcms.sql

# Update configuration
nano reach/dbconfig.php
# (Update database credentials)
```

### For Docker/VPS

```bash
# Clone repository
git clone your-repo-url reach
cd reach

# Build and deploy
docker-compose up -d

# Or for traditional VPS
php -S localhost:8000
```

### Database Import

```bash
# Local import
mysql -u root -p reach_db < wordcms.sql

# Remote import
mysql -h hostname -u username -p dbname < wordcms.sql

# Via SSH
ssh user@host "mysql -u username -p dbname < schema.sql"
```

---

**Estimated Deployment Time**: 30-60 minutes  
**Difficulty Level**: Intermediate  

For support: Review README.md or check troubleshooting section
