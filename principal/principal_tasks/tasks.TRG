TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER prevent_past_due_date\nBEFORE INSERT ON tasks\nFOR EACH ROW\nBEGIN\n    IF NEW.due_date IS NOT NULL AND NEW.due_date < CURDATE() THEN\n        SIGNAL SQLSTATE \'45000\' \n        SET MESSAGE_TEXT = \'Due date cannot be in the past\';\n    END IF;\nEND'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='utf8mb4'
connection_cl_names='utf8mb4_general_ci'
db_cl_names='utf8mb4_general_ci'
created=1774356236441929
