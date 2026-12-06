# SLCB Library Catalog

**Name:** Glenn Emmanuel S. Villa  
**Section:** BSIT 3-B  
**School:** St. Louis College of Bulanao

## Project Description

This project is a simple library catalog. It uses JSON to store book information, PHP to show the books, and MySQL to save book records.

## Project Files

- **fixed.json** – Corrected JSON file.
- **books.json** – List of library books.
- **catalog.php** – Shows the books on a webpage.
- **books-api.php** – Shows book data in JSON format.
- **books-db.php** – Gets books from the database.
- **books.sql** – Database export.

## Part 1: JSON Errors and Fixes

1. **Line 3:** Used single quotes. Changed them to double quotes.
2. **Line 9:** Used `True`. Changed it to `true`.
3. **Line 10:** Number had a leading zero. Changed `03` to `3`.
4. **Line 11:** Had an extra comma in the array. Removed it.
5. **Line 12:** Had an extra comma after the book details. Removed it.
6. **Line 14:** Missing double quotes around `isbn`. Added them.
7. **Line 16:** Had a comment, which is not allowed in JSON. Removed it.
8. **Line 18:** Missing a comma after copies. Added it.

## Features

- Shows the list of books.
- Shows the number of copies and available books.
- Can filter books by genre.
- Can filter available books.
- Connects to a MySQL database.
- Shows an error if the JSON or database connection has a problem.

## Screenshots

### JSON Files

**Fixed JSON validation**

![Fixed JSON](screenshots/fixed-json.png)

**Books JSON**

![Books JSON](screenshots/books-json.png)

### PHP Catalog

**Working catalog**

![Working Catalog](screenshots/catalog-working.png)

**Invalid JSON error**

![Catalog Error](screenshots/catalog-error.png)

### API Tests in Postman

**All books**

![API All Books](screenshots/postman-api-all-books.png)

**Poetry filter**

![API Poetry](screenshots/postman-api-poetry.png)

**Available books filter**

![API Available](screenshots/postman-api-available.png)

**Combined filters**

![API Combined](screenshots/postman-api-combined.png)

### Database Tests in Postman

**Successful database connection**

![Database Success](screenshots/postman-database-success.png)

**Database connection error**

![Database Error](screenshots/postman-database-error.png)

## Reflection Questions

**1. Why does `books-api.php` send a Content-Type header, but `catalog.php` does not?**

The API sends JSON data, so it needs to tell other programs that the data is in JSON format. The catalog shows an HTML page, so it does not need that header.

**2. Why do we need to convert `"1"` to `true` and `"Poetry,Classic"` to an array?**

MySQL gives some values as text. We need to convert them so they have the correct data types when they are sent as JSON.

**3. What happens if we forget `array_values()` after filtering?**

The filtered books might become a JSON object instead of an array. This can cause problems for programs that expect a list of books.

## What I Learned

I learned how to use JSON, PHP, and MySQL in one project. I also learned how to filter books, fix errors, and connect PHP to a database.

## Conclusion

This activity helped me understand how JSON, PHP, and MySQL work together. I also gained more practice in making a simple library catalog.
