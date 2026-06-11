SET LINESIZE 200
SET PAGESIZE 50
COLUMN id          FORMAT 99
COLUMN first_name  FORMAT A10
COLUMN last_name   FORMAT A12
COLUMN email       FORMAT A30
COLUMN role        FORMAT A6
COLUMN is_active   FORMAT 9
COLUMN created_at  FORMAT A25
COLUMN last_login  FORMAT A25

SELECT id, first_name, last_name, email, role, is_active, created_at FROM users;