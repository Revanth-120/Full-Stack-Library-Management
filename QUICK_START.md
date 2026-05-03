# 🚀 QUICK START GUIDE - Digital Library System

## ⚡ 5-Minute Setup

### Prerequisites
- XAMPP installed (with Apache & MySQL)
- Internet browser (Chrome, Firefox, Safari, Edge)

### Step 1: Copy Project (30 seconds)
```
1. Copy "digital" folder
2. Paste into: C:\xampp\htdocs\
3. Path should be: C:\xampp\htdocs\digital\
```

### Step 2: Start Services (1 minute)
```
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Wait for "Running" status
```

### Step 3: Create Database (2 minutes)
```
1. Open browser → http://localhost/phpmyadmin/
2. Click "SQL" tab (top menu)
3. Open file: digital/database/schema.sql
4. Copy ALL content
5. Paste into phpMyAdmin SQL box
6. Click "Go" button
7. Wait for success message ✓
```

### Step 4: Access Application (30 seconds)
```
Open browser → http://localhost/digital/
```

### Done! 🎉

---

## 🎯 First Actions to Take

### 1. Add Some Books
- Click "Add Book" in sidebar
- Add a few books (Sample: "The Great Gatsby", "1984", etc.)
- View books in "View Books" section

### 2. Register Students
- Click "Add Student"
- Add a few student records
- Use email format: name@example.com

### 3. Test Issue Feature
- Click "Issue Book"
- Search for a student (type student ID or name)
- Search for a book (type book title or ID)
- Select today's date
- Click "Issue Book"

### 4. Test Return Feature
- Click "Return Book"
- Search for an issue (use issue ID)
- Set return date
- Late charges calculated automatically
- Click "Return Book"

### 5. Check Dashboard
- Click "Dashboard" in sidebar
- View statistics (Total Books, Issued, etc.)
- View recent activity

---

## 🔧 Common Issues & Quick Fixes

### ❌ "Cannot connect to Database"
```
Fix: Check if MySQL is running in XAMPP
→ Open XAMPP Control Panel
→ Ensure MySQL shows "Running" status
```

### ❌ "Page shows Database error"
```
Fix: Re-import SQL schema
→ Open http://localhost/phpmyadmin/
→ Delete "digital_library" database
→ Repeat Step 3 above
```

### ❌ "Page is blank or 404 error"
```
Fix: Verify project location
→ Check folder is in: C:\xampp\htdocs\digital\
→ Clear browser cache (Ctrl+Shift+Del)
→ Restart browser
```

### ❌ "Forms not working"
```
Fix: Check browser console
→ Open browser → Press F12 (Developer Tools)
→ Check Console tab for errors
→ Ensure all PHP files exist in php/ folder
```

---

## 📱 Test Account Data (Already in Database)

### Sample Students:
- **ID**: STU001, **Name**: Rajesh Kumar, **Email**: rajesh.kumar@example.com
- **ID**: STU002, **Name**: Priya Singh, **Email**: priya.singh@example.com
- **ID**: STU003, **Name**: Amit Patel, **Email**: amit.patel@example.com

### Sample Books:
- "The Great Gatsby"
- "To Kill a Mockingbird"
- "1984"
- "Sapiens"
- "Python Programming"

---

## 🌐 URL Reference

| Feature | URL |
|---------|-----|
| Dashboard | http://localhost/digital/ |
| Add Book | http://localhost/digital/add_book.html |
| Add Student | http://localhost/digital/add_student.html |
| Issue Book | http://localhost/digital/issue_book.html |
| Return Book | http://localhost/digital/return_book.html |
| View Books | http://localhost/digital/php/view_books.php |
| View Issued | http://localhost/digital/php/view_issued.php |
| phpMyAdmin | http://localhost/phpmyadmin/ |

---

## ✅ Success Checklist

- [ ] XAMPP installed and running
- [ ] Apache service "Running"
- [ ] MySQL service "Running"
- [ ] Project copied to C:\xampp\htdocs\digital\
- [ ] Database created (digital_library)
- [ ] Schema.sql imported successfully
- [ ] Can access http://localhost/digital/
- [ ] Dashboard shows statistics
- [ ] Can add books
- [ ] Can register students
- [ ] Can issue books
- [ ] Can return books

---

## 📞 Need Help?

1. Check the main README.md file in the project
2. Review Troubleshooting section
3. Check browser's developer console (F12)
4. Verify MySQL is running
5. Verify all files are in correct folders

---

**You're ready to go! Start managing your library! 📚✨**
