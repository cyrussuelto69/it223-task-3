<?php
require "db.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 10px;
    }

    h3 {
        text-align: center;
    }

    a {
        
        text-decoration: none;
        color: blue;
        padding: 5%;
        border-radius: 4px;

    }

    a :hover {
        background-color: lightgreen;
        text-decoration: none;
        color: white;
        padding: 5%;
        border-radius: 4px;
        transition: 0.2s;
    }
</style>

<body>

    <h3>MySQL String Functions </h3>
    <table>
        <thead>
            <tr>
                <th>SQL Funcction</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>ASCII()</td>
                <td>Returns the ASCII value of the first character in a string</td>
                <td>SELECT name, ASCII(name) FROM students;</td>
                <td><a href="ascii.php" target="_blank">View Output</a></td>
            </tr>
            <td>CHAR_LENGTH()</td>
            <td>Return the length of the string</td>
            <td>SELECT name, CHAR_LENGTH(name) FROM students;</td>
            <td><a href="char_length.php" target="_blank">View Output</a></td>
            <tr>

            </tr>
            <tr>
                <td>COUNT()</td>
                <td>Counts number of records</td>
                <td>SELECT COUNT(*) FROM students;</td>
                <td><a href="count.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>CONCAT()</td>
                <td>Joins two or more strings together</td>
                <td>SELECT CONCAT(name, ' - ', course) FROM students;</td>
                <td><a href="concat.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>CONCAT_WS()</td>
                <td>Joins strings using a specified separator</td>
                <td>SELECT CONCAT_WS(' | ', name, course, grade) FROM students;</td>
                <td><a href="concat_ws.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>FIELD()</td>
                <td>Returns the index position of a value in a list</td>
                <td>SELECT name, FIELD(course, 'BSIS', 'BSIT', 'BACOMM') FROM students;</td>
                <td><a href="field.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>FIND_IN_SET()</td>
                <td>Returns the position of a value in a comma-separated list</td>
                <td>SELECT name, FIND_IN_SET(course, 'BSIS,BSIT,BACOMM') FROM students;</td>
                <td><a href="find_in_set.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>FORMAT()</td>
                <td>The FORMAT() function formats a number to a format like "#,###,###.##", <br> rounded to a specified
                    number of decimal places, then it returns the result as a string.</td>
                <td>SELECT name, FORMAT(grade, 2) FROM students;</td>
                <td><a href="format.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>INSERT()</td>
                <td>Inserts a string within another string</td>
                <td>SELECT name, INSERT(name, 1, 0, 'Student: ') FROM students;</td>
                <td><a href="insert.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>INSTR()</td>
                <td>The INSTR() function returns the position of the first <br> occurrence of a string in another
                    string.</td>
                <td>SELECT name, INSTR(name, 'a') FROM students;</td>
                <td><a href="instr.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LCASE()</td>
                <td>Converts a string to lowercase</td>
                <td>SELECT LCASE(name) FROM students;</td>
                <td><a href="lcase.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LEFT()</td>
                <td>Returns a specified number of characters from the left</td>
                <td>SELECT LEFT(name, 4) FROM students;</td>
                <td><a href="left.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LENGTH()</td>
                <td>Returns the length of a string in bytes</td>
                <td>SELECT name, LENGTH(name) FROM students;</td>
                <td><a href="length.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LOCATE()</td>
                <td>Returns the position of a substring in a string</td>
                <td>SELECT name, LOCATE('a', name) FROM students;</td>
                <td><a href="locate.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LOWER()</td>
                <td>Converts a string to lowercase</td>
                <td>SELECT LOWER(name) FROM students;</td>
                <td><a href="lower.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LPAD()</td>
                <td>Pads the left side of a string with characters</td>
                <td>SELECT name, LPAD(grade, 5, '0') FROM students;</td>
                <td><a href="lpad.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LTRIM()</td>
                <td>Removes leading spaces from a string</td>
                <td>SELECT LTRIM(' Sample Text');</td>
                <td><a href="ltrim.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>MID()</td>
                <td>Extracts characters from a string</td>
                <td>SELECT MID(name, 1, 4) FROM students;</td>
                <td><a href="mid.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>POSITION()</td>
                <td>Returns the position of a substring in a string</td>
                <td>SELECT POSITION('a' IN name) FROM students;</td>
                <td><a href="position.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>REPEAT()</td>
                <td>Repeats a string a specified number of times</td>
                <td>SELECT REPEAT('*', grade/10) FROM students;</td>
                <td><a href="repeat.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>REPLACE()</td>
                <td>Replaces occurrences of a substring in a string</td>
                <td>SELECT REPLACE(name, ' ', '-') FROM students;</td>
                <td><a href="replace.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>REVERSE()</td>
                <td>Reverses the characters in a string</td>
                <td>SELECT REVERSE(name) FROM students;</td>
                <td><a href="reverse.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>RIGHT()</td>
                <td>Returns characters from the right side of a string</td>
                <td>SELECT RIGHT(name, 4) FROM students;</td>
                <td><a href="right.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>RPAD()</td>
                <td>Pads the right side of a string with characters</td>
                <td>SELECT name, RPAD(grade, 5, '0') FROM students;</td>
                <td><a href="rpad.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>RTRIM()</td>
                <td>Removes trailing spaces from a string</td>
                <td>SELECT RTRIM('Sample Text ');</td>
                <td><a href="rtrim.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>SPACE()</td>
                <td>Returns a string containing a number of spaces</td>
                <td>SELECT CONCAT('Hi', SPACE(5), 'There');</td>
                <td><a href="space.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>STRCMP()</td>
                <td>Compares two strings</td>
                <td>SELECT STRCMP(name, 'Axell Rose') FROM students;</td>
                <td><a href="strcmp.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>SUBSTRING_INDEX()</td>
                <td>Returns substring before a delimiter</td>
                <td>SELECT SUBSTRING_INDEX(name, ' ', 1) FROM students;</td>
                <td><a href="substring_index.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>TRIM()</td>
                <td>Removes leading and trailing spaces</td>
                <td>SELECT TRIM(' Sample Text ');</td>
                <td><a href="trim.php" target="_blank">View Output</a></td>
            </tr>


            <tr>
                <td>UPPER()</td>
                <td>Converts name to uppercase</td>
                <td>SELECT UPPER(name) FROM students;</td>
                <td><a href="upper.php" target="_blank">View Output</a></td>
            </tr>
           
        </tbody>
    </table>

    <h3>MySQL Numeric Functions </h3>
    <table>
        <thead>
            <tr>
                <th>SQL Funcction</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>ABS()</td>
                <td>Returns the absolute value of a number</td>
                <td>SELECT ABS(-75);</td>
                <td><a href="abs.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>ACOS()</td>
                <td>Return the arc cosine of a number</td>
                <td>SELECT ACOS(0.25);</td>
                <td><a href="acos.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>ASIN()</td>
                <td>Return the arc sine of a number</td>
                <td>SELECT ASIN(0.5);</td>
                <td><a href="asin.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>ATAN()</td>
                <td>Return the arc tangent of a number</td>
                <td>SELECT ATAN(1);</td>
                <td><a href="atan.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>AVG()</td>
                <td>Gets average grade</td>
                <td>SELECT AVG(grade) FROM students;</td>
                <td><a href="avg.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>EXP()</td>
                <td>Returns e raised to the power of a number</td>
                <td>SELECT EXP(1);</td>
                <td><a href="exp.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>FLOOR()</td>
                <td>Rounds a number down to the nearest integer</td>
                <td>SELECT FLOOR(4.9);</td>
                <td><a href="floor.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>GREATEST()</td>
                <td>Returns the largest value in a list</td>
                <td>SELECT GREATEST(10, 45, 32, 8);</td>
                <td><a href="greatest.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LEAST()</td>
                <td>Returns the smallest value in a list</td>
                <td>SELECT LEAST(10, 45, 32, 8);</td>
                <td><a href="least.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LN()</td>
                <td>Returns the natural logarithm of a number</td>
                <td>SELECT LN(grade) FROM students;</td>
                <td><a href="ln.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>LOG()</td>
                <td>Returns the logarithm of a number (base 10)</td>
                <td>SELECT LOG(grade) FROM students;</td>
                <td><a href="log.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>MAX()</td>
                <td>Returns the highest value in a column</td>
                <td>SELECT MAX(grade) FROM students;</td>
                <td><a href="max.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>MIN()</td>
                <td>Returns the lowest value in a column</td>
                <td>SELECT MIN(grade) FROM students;</td>
                <td><a href="min.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>MOD()</td>
                <td>Returns the remainder of a division</td>
                <td>SELECT grade MOD 5 FROM students;</td>
                <td><a href="mod.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>PI()</td>
                <td>Returns the Value of pi</td>
                <td>SELECT PI();</td>
                <td><a href="pi.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>POW()</td>
                <td>Raises a number to a specified power</td>
                <td>SELECT POW(grade, 2) FROM students;</td>
                <td><a href="pow.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>RADIANS()</td>
                <td>Converts degrees to radians</td>
                <td>SELECT RADIANS(grade) FROM students;</td>
                <td><a href="radians.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>RAND()</td>
                <td>Returns a random number between 0 and 1</td>
                <td>SELECT RAND();</td>
                <td><a href="rand.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>ROUND()</td>
                <td>Rounds a number to a specified decimal place</td>
                <td>SELECT ROUND(grade / 3, 2) FROM students;</td>
                <td><a href="round.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>SIGN()</td>
                <td>Returns the sign of a number</td>
                <td>SELECT SIGN(grade - 90) FROM students;</td>
                <td><a href="sign.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>SIN()</td>
                <td>Returns the sine of a number (radians)</td>
                <td>SELECT SIN(RADIANS(grade)) FROM students;</td>
                <td><a href="sin.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>SQRT()</td>
                <td>Returns the square root of a number</td>
                <td>SELECT SQRT(grade) FROM students;</td>
                <td><a href="sqrt.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>SUM()</td>
                <td>Returns the total sum of a column</td>
                <td>SELECT SUM(grade) FROM students;</td>
                <td><a href="sum.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>TAN()</td>
                <td>Returns the tangent of a number</td>
                <td>SELECT TAN(RADIANS(grade)) FROM students;</td>
                <td><a href="tan.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>TRUNCATE()</td>
                <td>Truncates a number to a specified decimal place</td>
                <td>SELECT TRUNCATE(grade / 3, 1) FROM students;</td>
                <td><a href="truncate.php" target="_blank">View Output</a></td>
            </tr>
            

        </tbody>
    </table>

    <h3>SQL Date Funtions</h3>
    <table>
        <thead>
            <tr>
                <th>SQL Funcction</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>ADDDATE()</td>
                <td>Adds a specified number of days to a date</td>
                <td>SELECT ADDDATE(created_at, 7) FROM students;</td>
                <td><a href="adddate.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>ADDTIME()</td>
                <td>Adds a time value to a datetime</td>
                <td>SELECT ADDTIME(created_at, '02:30:00') FROM students;</td>
                <td><a href="addtime.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>CURDATE()</td>
                <td>Returns the current date</td>
                <td>SELECT CURDATE();</td>
                <td><a href="curdate.php" target="_blank">View Output</a></td>
            </tr>

            <tr>
                <td>CURRENT_TIMESTAMP()</td>
                <td>Returns the current date and time</td>
                <td>SELECT CURRENT_TIMESTAMP();</td>
                <td><a href="current_timestamp.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>DATE()</td>
                <td>Extract date from datetime</td>
                <td>SELECT DATE(CURRENT_STAMP());</td>
                <td><a href="date.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>DATEDIFF()</td>
                <td>Days between two dates</td>
                <td>SELECT DATEDIFF('2026-02-10', '2026-02-01');</td>
                <td><a href="datediff.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>DATE_FORMAT()</td>
                <td>Format a date</td>
                <td>SELECT DATE_FORMAT(date, format);</td>
                <td><a href="date_format.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>DATE_SUB()</td>
                <td>Subtract interval from date</td>
                <td>SELECT DATE_SUB(date, INTERVAL);</td>
                <td><a href="date_sub.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>DAY()</td>
                <td>Return the day of the month for a date:</td>
                <td>SELECT DAY(CURRENT_DATE()) AS day_today;</td>
                <td><a href="day.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>MONTH()</td>
                <td>Return the month part of a date:</td>
                <td>SELECT MONTH(CURRENT_DATE()) AS month_today;</td>
                <td><a href="month.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>YEAR()</td>
                <td>Return the year part of a date:</td>
                <td>SELECT YEAR(CURRENT_DATE()) AS year_today;</td>
                <td><a href="year.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>NOW()</td>
                <td>Return current date and time:</td>
                <td>SELECT NOW() AS now_time;</td>
                <td><a href="now.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>STR_TO_DATE()</td>
                <td>Converts a string into a date</td>
                <td>SELECT STR_TO_DATE('05-02-2026', '%d-%m-%Y') AS converted_date;</td>
                <td><a href="str_to_date.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>TIMESTAMPDIFF()</td>
                <td>Difference between two dates in a chosen unit</td>
                <td>SELECT TIMESTAMPDIFF(DAY, '2026-02-01', '2026-02-10') AS diff_days;</td>
                <td><a href="timestampdiff.php" target="_blank">View Output</a></td>
            </tr>
        </tbody>
    </table>

    <h3>SQL Advanced Funtions</h3>
    <table>
        <thead>
            <tr>
                <th>SQL Funcction</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>BIN()</td>
                <td>Converts a number to binary</td>
                <td>SELECT BIN(10);</td>
                <td><a href="bin.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>BINARY()</td>
                <td>Forces binary comparison (case-sensitive)</td>
                <td>SELECT BINARY "HELLO" = "hello";</td>
                <td><a href="binary.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>CASE()</td>
                <td>Go through conditions and return a value when the first condition is met</td>
                <td>SELECT<br>
                    CASE <br>
                    WHEN 85 >= 75 THEN 'Passed'<br>
                    ELSE 'Failed' <br>
                    END AS status;</td>
                <td><a href="case.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>COALESCE()</td>
                <td>The COALESCE() function returns the first non-null value in a list.</td>
                <td>SELECT COALESCE(NULL, NULL, 'Not_null') AS result;</td>
                <td><a href="coalesce.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>CONNECTION_ID()</td>
                <td>The CONNECTION_ID() function returns the unique connection ID for the current connection.</td>
                <td>SELECT CONNECTION_ID() AS conn_id;</td>
                <td><a href="connection_id.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>CONV()</td>
                <td>The CONV() function converts a number from one numeric base system to another, and returns the
                    result as a string value.</td>
                <td>SELECT CONV(15, 10, 2) AS converted;</td>
                <td><a href="conv.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>CONVERT()</td>
                <td>The CONVERT() function converts a value into the specified datatype or character set.</td>
                <td>SELECT CONVERT('2026-02-05', DATE) AS converted_date;</td>
                <td><a href="convert.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>CURRENT_USER()</td>
                <td>Return the user name and host name for the MySQL account</td>
                <td>SELECT CURRENT_USER() AS db_user;</td>
                <td><a href="current_user.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>DATABASE()</td>
                <td>The DATABASE() function returns the name of the current database.</td>
                <td>SELECT DATABASE() AS db_name;</td>
                <td><a href="database.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>IF()</td>
                <td>The IF() function returns a value if a condition is TRUE, or another value if a condition is FALSE.
                </td>
                <td>SELECT IF(80 >= 75, 'Passed', 'Failed') AS result;</td>
                <td><a href="if.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>IFNULL()</td>
                <td>The IFNULL() function returns a specified value if the expression is NULL.</td>
                <td>SELECT IFNULL(NULL, 'Default Value') AS result;</td>
                <td><a href="ifnull.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>ISNULL()</td>
                <td>Test whether an expression is NULL</td>
                <td>SELECT ISNULL(1);</td>
                <td><a href="isnull.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>NULLIF()</td>
                <td>The NULLIF() function compares two expressions and returns NULL if they are equal. Otherwise, the
                    first expression is returned.</td>
                <td>SELECT NULLIF(5, 5) AS result;</td>
                <td><a href="nullif.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>SESSION_USER()</td>
                <td>Return the current user name and host name for the MySQL connection:</td>
                <td>SELECT SESSION_USER() AS session_user;</td>
                <td><a href="session_user.php" target="_blank">View Output</a></td>
            </tr>
            <tr>
                <td>VERSION()</td>
                <td>Return the current version of the MySQL database</td>
                <td>SELECT VERSION() AS current_version;</td>
                <td><a href="version.php" target="_blank">View Output</a></td>
            </tr>
        </tbody>
    </table>

</body>

</html>