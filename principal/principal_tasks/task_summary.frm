TYPE=VIEW
query=select count(0) AS `total_tasks`,sum(`principal_tasks`.`tasks`.`status` = \'Pending\') AS `pending_tasks`,sum(`principal_tasks`.`tasks`.`status` = \'In Progress\') AS `in_progress_tasks`,sum(`principal_tasks`.`tasks`.`status` = \'Completed\') AS `completed_tasks`,sum(`principal_tasks`.`tasks`.`priority` = \'High\' and `principal_tasks`.`tasks`.`status` <> \'Completed\') AS `high_priority_active`,sum(`principal_tasks`.`tasks`.`due_date` < curdate() and `principal_tasks`.`tasks`.`status` <> \'Completed\') AS `overdue_tasks` from `principal_tasks`.`tasks`
md5=976b21832952dbee434357d6972360b0
updatable=0
algorithm=0
definer_user=root
definer_host=localhost
suid=2
with_check_option=0
timestamp=0001774356236151838
create-version=2
source=SELECT \n    COUNT(*) AS total_tasks,\n    SUM(status = \'Pending\') AS pending_tasks,\n    SUM(status = \'In Progress\') AS in_progress_tasks,\n    SUM(status = \'Completed\') AS completed_tasks,\n    SUM(priority = \'High\' AND status != \'Completed\') AS high_priority_active,\n    SUM(due_date < CURDATE() AND status != \'Completed\') AS overdue_tasks\nFROM tasks
client_cs_name=utf8mb4
connection_cl_name=utf8mb4_general_ci
view_body_utf8=select count(0) AS `total_tasks`,sum(`principal_tasks`.`tasks`.`status` = \'Pending\') AS `pending_tasks`,sum(`principal_tasks`.`tasks`.`status` = \'In Progress\') AS `in_progress_tasks`,sum(`principal_tasks`.`tasks`.`status` = \'Completed\') AS `completed_tasks`,sum(`principal_tasks`.`tasks`.`priority` = \'High\' and `principal_tasks`.`tasks`.`status` <> \'Completed\') AS `high_priority_active`,sum(`principal_tasks`.`tasks`.`due_date` < curdate() and `principal_tasks`.`tasks`.`status` <> \'Completed\') AS `overdue_tasks` from `principal_tasks`.`tasks`
mariadb-version=100432
