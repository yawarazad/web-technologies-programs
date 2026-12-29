# Relational Databases and SQL: Online Programs

These programs continue Section 15.11. They use the database `results`.

### Program 15.5 Rank List with a Window Function

**Problem.** Display the students with their total and rank. Students with equal totals have the same rank.

```sql
USE results;
SELECT RANK() OVER (ORDER BY SUM(m.marks) DESC) AS place,
       s.name, SUM(m.marks) AS total
FROM students AS s JOIN marks AS m ON m.roll_no = s.roll_no
GROUP BY s.roll_no
ORDER BY place, s.name;
```

**Output**

```text
+-------+------------+-------+
| place | name       | total |
+-------+------------+-------+
|     1 | Asha Verma |   247 |
|     2 | Imran Khan |   215 |
|     3 | Neha Gupta |   175 |
|     4 | Ravi Kumar |    97 |
+-------+------------+-------+
```

**Explanation.** A **window function** calculates a value for each row from a group of rows, without combining the rows. `RANK` gives equal totals the same number and then leaves a gap: 1, 2, 2, 4. `DENSE_RANK` leaves no gap: 1, 2, 2, 3.

### Program 15.6 Result Sheet

**Problem.** Display the marks of each student in one row, with one column for each subject, the total and the result.

```sql
SELECT s.name,
       MAX(CASE WHEN m.subject_code = 'WT' THEN m.marks END) AS WT,
       MAX(CASE WHEN m.subject_code = 'DB' THEN m.marks END) AS DB,
       MAX(CASE WHEN m.subject_code = 'CN' THEN m.marks END) AS CN,
       SUM(m.marks) AS total,
       IF(COUNT(CASE WHEN m.marks >= 40 THEN 1 END) = 3, 'pass', 'fail') AS result
FROM students AS s JOIN marks AS m ON m.roll_no = s.roll_no
GROUP BY s.roll_no
ORDER BY s.roll_no;
```

**Output**

```text
+------------+------+------+------+-------+--------+
| name       | WT   | DB   | CN   | total | result |
+------------+------+------+------+-------+--------+
| Asha Verma |   82 |   74 |   91 |   247 | pass   |
| Imran Khan |   68 |   88 |   59 |   215 | pass   |
| Neha Gupta |   74 |   35 |   66 |   175 | fail   |
| Ravi Kumar |   45 | NULL |   52 |    97 | fail   |
+------------+------+------+------+-------+--------+
```

**Explanation.** `CASE` without `ELSE` gives `NULL`, which the aggregate functions ignore. `MAX` therefore gives the marks of the one subject. This form of a query is called a **pivot**. The absent student has fewer than three passes, and the result is *fail*.
