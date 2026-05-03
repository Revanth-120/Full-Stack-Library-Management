# 🔧 DETAILED SETUP INSTRUCTIONS

## Prerequisites Checklist
- [ ] Administrator access to computer
- [ ] Internet connection (for downloading XAMPP)
- [ ] At least 500 MB free disk space
- [ ] No conflicting services on ports 80 (Apache) and 3306 (MySQL)

---

## PART 1: XAMPP Installation & Configuration

### Step 1.1: Download XAMPP

**Windows:**
1. Go to https://www.apachefriends.org/
2. Click "Download" for Windows (latest stable version)
3. File will be named: xampp-windows-x64-XXXXXX-installer.exe

**Mac:**
1. Go to https://www.apachefriends.org/
2. Click "Download" for macOS
3. File will be named: xampp-osx-XXXXXX-installer.dmg

**Linux:**
1. Go to https://www.apachefriends.org/
2. Click "Download" for Linux
3. Follow instructions on their site

### Step 1.2: Install XAMPP

**Windows:**
1. Run the downloaded .exe file
2. Click through the installer (accept defaults)
3. Choose installation path: `C:\xampp\` (recommended)
4. Check "Apache" and "MySQL" to be installed
5. Finish installation
6. XAMPP Control Panel will open automatically

**Mac:**
1. Open the .dmg file
2. Drag XAMPP folder to Applications folder
3. Open Applications → XAMPP folder
4. Run manager-osx application

**Linux:**
```bash
cd /tmp
wget https://sourceforge.net/projects/xampp/files/XAMPP%20Linux/[version]/xampp-linux-x64-[version]-installer.run
chmod +x xampp-linux-x64-[version]-installer.run
sudo ./xampp-linux-x64-[version]-installer.run
```

### Step 1.3: Start XAMPP Services

**Windows:**
1. Open XAMPP Control Panel
2. Look for "Apache" row
3. Click green "Start" button next to Apache
4. Wait until Status shows: "Running" (green)
5. Look for "MySQL" row
6. Click green "Start" button next to MySQL
7. Wait until Status shows: "Running" (green)

**Mac:**
1. Open XAMPP Manager
2. Click "Manage Servers"
3. Select "Apache Web Server" → Click "Start"
4. Select "MySQL Database" → Click "Start"

**Linux:**
```bash
sudo /opt/lampp/lampp start
```

### Verify XAMPP is Running

1. Open browser → http://localhost/
2. You should see "Welcome to XAMPP" page
3. This confirms Apache is working
4. All green indicators = Success ✓

---

## PART 2: Project Installation

### Step 2.1: Locate Project Installation Path

**Windows:**
- Path: `C:\xampp\htdocs\`

**Mac:**
- Path: `/Applications/XAMPP/htdocs/`

**Linux:**
- Path: `/opt/lampp/htdocs/`

### Step 2.2: Copy Project Files

1. **Copy** the entire `digital` folder (from your download location)
2. **Paste** into the htdocs folder
3. Final path should be:
   - **Windows**: `C:\xampp\htdocs\digital\`
   - **Mac**: `/Applications/XAMPP/htdocs/digital/`
   - **Linux**: `/opt/lampp/htdocs/digital/`

### Step 2.3: Verify Project Files

1. Open file explorer/finder
2. Navigate to htdocs/digital/
3. You should see:
   ```
   digital/
   ├── index.html
   ├── add_book.html
   ├── add_student.html
   ├── issue_book.html
   ├── return_book.html
   ├── README.md
   ├── QUICK_START.md
   ├── SETUP_GUIDE.md (this file)
   ├── css/
   │   └── style.css
   ├── js/
   │   └── script.js
   ├── php/
   │   ├── db.php
   │   ├── add_book.php
   │   ├── add_student.php
   │   ├── issue.php
   │   ├── return.php
   │   ├── view_books.php
   │   ├── view_issued.php
   │   ├── get_dashboard.php
   │   ├── search_student.php
   │   ├── search_book.php
   │   └── search_issue.php
   └── database/
       └── schema.sql
   ```

---

## PART 3: Database Creation

### Step 3.1: Access phpMyAdmin

1. Open browser
2. Go to: **http://localhost/phpmyadmin/**
3. You should see phpMyAdmin login (usually auto-logged in)
4. If not logged in, use:
   - **Username**: root
   - **Password**: (leave blank/empty)

### Step 3.2: Create Database (Method 1 - Using SQL File)

**Most Recommended:**

1. In phpMyAdmin, click **SQL** tab (at the top)
2. Open file: `digital/database/schema.sql` (in any text editor)
3. **Select All** text (Ctrl+A)
4. **Copy** (Ctrl+C)
5. Go back to phpMyAdmin SQL tab
6. **Paste** into the SQL editor (Ctrl+V)
7. Click **Go** button
8. Wait for success message ✓

**Result in messages:**
```
Query: CREATE DATABASE IF NOT EXISTS digital_library - OK
Query: USE digital_library - OK
Query: CREATE TABLE books ... - OK
... (more messages)
```

### Step 3.3: Create Database (Method 2 - Manual Creation)

**If Method 1 doesn't work:**

1. In phpMyAdmin, on left side, click **New**
2. Type database name: `digital_library`
3. Choose collation: `utf8mb4_unicode_ci`
4. Click **Create**
5. New database appears on the left side
6. Click on `digital_library` to select it
7. Click **SQL** tab
8. Copy content from `digital/database/schema.sql`
9. Paste and click **Go**

### Step 3.4: Verify Tables Created

1. In phpMyAdmin left side
2. Click on `digital_library` database
3. You should see **3 tables**:
   - books
   - students
   - issued_books
4. Click each table to verify tables have data (sample data included)

---

## PART 4: Configure Database Connection (if needed)

### Default Configuration (Usually Works)

File: `digital/php/db.php`

```php
define('DB_SERVER', 'localhost');  // MySQL server
define('DB_USER', 'root');          // Username
define('DB_PASSWORD', '');          // Password (empty for XAMPP default)
define('DB_NAME', 'digital_library'); // Database name
```

### If You Changed XAMPP Password

1. Open file: `digital/php/db.php`
2. Find the line: `define('DB_PASSWORD', '');`
3. Replace empty string with your password: `define('DB_PASSWORD', 'yourpassword');`
4. Save file

### If You Changed MySQL Port

1. XAMPP default MySQL port: 3306
2. If changed, modify `db.php`:
   ```php
   $conn = new mysqli('localhost:3307', 'root', '', 'digital_library');
   // Change 'localhost' to 'localhost:3307' (use your port)
   ```

---

## PART 5: Test Application

### Step 5.1: Access Main Page

1. Open browser
2. Go to: **http://localhost/digital/**
3. You should see the Dashboard with:
   - Sidebar navigation ✓
   - Title: "Library Dashboard" ✓
   - Stats cards (might show 0 initially) ✓

### Step 5.2: Add Sample Data

**Add a Book:**
1. Click "Add Book" in sidebar
2. Fill in:
   - Title: "The Great Gatsby"
   - Author: "F. Scott Fitzgerald"
   - Category: "Fiction"
   - Quantity: 5
3. Click "Add Book"
4. Should see success message ✓

**Add a Student:**
1. Click "Add Student"
2. Fill in:
   - Student ID: "TEST001"
   - Name: "Test Student"
   - Email: "test@example.com"
   - Phone: "9876543210"
3. Click "Register Student"
4. Should see success message ✓

**Issue a Book:**
1. Click "Issue Book"
2. Search Student ID: "TEST001" (select from suggestions)
3. Search Book: "The Great Gatsby" (select from suggestions)
4. Date will auto-fill with today
5. Click "Issue Book"
6. Should see success message ✓

**Return a Book:**
1. Click "Return Book"
2. Enter Issue ID (usually starts from 1)
3. Return Date will auto-fill
4. Fine will calculate if late
5. Click "Return Book"
6. Should see success message ✓

### Step 5.3: Verify Dashboard Updates

1. Click "Dashboard"
2. Statistics should update:
   - Total Books: 1 ✓
   - Issued Books: 0 ✓ (all returned)
   - Returned Books: 1 ✓
   - Recent Activity: Shows your action ✓

---

## Part 6: URL Reference Map

### Main Pages
| Page | URL | Purpose |
|------|-----|---------|
| Dashboard | http://localhost/digital/ | Home & statistics |
| Add Book Form | http://localhost/digital/add_book.html | Register new books |
| Add Student Form | http://localhost/digital/add_student.html | Register students |
| Issue Book Form | http://localhost/digital/issue_book.html | Issue books |
| Return Book Form | http://localhost/digital/return_book.html | Record returns |
| View Books | http://localhost/digital/php/view_books.php | List all books |
| View Issues | http://localhost/digital/php/view_issued.php | List all issues |

### Admin Tools
| Tool | URL | Purpose |
|------|-----|---------|
| phpMyAdmin | http://localhost/phpmyadmin/ | Database management |
| XAMPP Dashboard | http://localhost/dashboard/ | XAMPP status |

---

## Part 7: Troubleshooting

### Issue: "This site can't be reached"

**Solution:**
1. Make sure XAMPP is running (both Apache & MySQL green)
2. Check URL: http://localhost/digital/ (not https)
3. Restart Apache in XAMPP Control Panel
4. Clear browser cache (Ctrl+Shift+Del)

### Issue: "MySQL Connect Error"

**Solution:**
1. Verify MySQL is running (green in XAMPP)
2. Check credentials in php/db.php match your XAMPP config
3. Delete `digital_library` database and re-import schema.sql
4. Check MySQL port (default 3306)

### Issue: "Table Not Found"

**Solution:**
1. Tables may not be created
2. Go to phpMyAdmin
3. Delete the `digital_library` database
4. Re-import the complete schema.sql file
5. Verify 3 tables appear

### Issue: "Form Not Submitting"

**Solution:**
1. Open browser Developer Tools (F12)
2. Check Console tab for errors
3. Check if php/ folder files exist
4. Verify Apache is running
5. Check file permissions

### Issue: "Data Not Saving"

**Solution:**
1. Check MySQL is running
2. Verify database connection in browser console (F12)
3. Check server response in Network tab (F12)
4. Look for error messages in php/errors.log
5. Verify user has write permissions

---

## Part 8: Backup & Restore

### Backup Your Data

```sql
-- In phpMyAdmin, SQL tab
-- This creates a SQL backup
SELECT * FROM books;
SELECT * FROM students;
SELECT * FROM issued_books;
```

### Export Database

1. In phpMyAdmin
2. Select `digital_library` database
3. Click **Export** button
4. Choose **SQL** format
5. Click **Go**
6. Save the .sql file

### Restore Database

1. Create new database (or delete existing)
2. In phpMyAdmin, click **Import**
3. Choose your backup .sql file
4. Click **Go**

---

## Part 9: Performance Tips

1. **Clear Browser Cache** regularly
2. **Use Chrome** for development (faster)
3. **Minimize Tabs** to reduce server load
4. **Restart XAMPP** weekly
5. **Check Database** for duplicate entries
6. **Use View Books** page to monitor data
7. **Close Unused Windows**

---

## Part 10: Next Steps

1. ✅ Set up XAMPP
2. ✅ Install project
3. ✅ Create database
4. ✅ Test basic functionality
5. ⬜ **Add more books**
6. ⬜ **Register more students**
7. ⬜ **Test all features**
8. ⬜ **Explore sample data**
9. ⬜ **Read main README.md**
10. ⬜ **Customize for your use**

---

## 📧 Final Checklist

- [ ] XAMPP installed and running
- [ ] Apache service showing green
- [ ] MySQL service showing green
- [ ] Project files in C:\xampp\htdocs\digital\
- [ ] Database `digital_library` created
- [ ] All 3 tables created (books, students, issued_books)
- [ ] Can access http://localhost/digital/
- [ ] Can add books
- [ ] Can register students
- [ ] Can issue and return books
- [ ] Dashboard shows statistics
- [ ] Database has sample data

---

## 🎉 SUCCESS!

If everything above is working, your Digital Library System is **fully operational**!

**Start using the application:**
- http://localhost/digital/

**Read for more details:**
- README.md (Full documentation)
- QUICK_START.md (Quick reference)

---

**Happy Managing! 📚✨**
