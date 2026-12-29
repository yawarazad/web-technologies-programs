SELECT j.title, MIN(m.marks) AS lowest
FROM subjects AS j JOIN marks AS m ON m.subject_code = j.code
GROUP BY j.code
ORDER BY j.title;
