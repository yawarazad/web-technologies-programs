SELECT s.name
FROM students AS s
WHERE EXISTS (SELECT * FROM marks AS m WHERE m.roll_no = s.roll_no AND m.marks IS NOT NULL)
  AND NOT EXISTS (
    SELECT * FROM marks AS m
    WHERE m.roll_no = s.roll_no
      AND m.marks <= (SELECT AVG(x.marks) FROM marks AS x WHERE x.subject_code = m.subject_code));
