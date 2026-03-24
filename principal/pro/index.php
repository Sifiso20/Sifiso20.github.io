<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Mr Ndlovu's Task Manager | EduFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fc;
            padding: 20px;
            color: #1e293b;
        }

        .dashboard {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header-card {
            background: white;
            border-radius: 28px;
            padding: 20px 28px;
            margin-bottom: 28px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03), 0 2px 6px rgba(0,0,0,0.05);
            border: 1px solid #e9eef3;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .title-section h1 {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e3c72, #2b4c7c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        .title-section p {
            color: #5b6e8c;
            font-size: 0.9rem;
            margin-top: 6px;
        }

        .stats-badge {
            background: #eef2ff;
            padding: 10px 20px;
            border-radius: 60px;
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        .stat {
            display: flex;
            align-items: baseline;
            gap: 6px;
            font-weight: 500;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1e4a76;
        }

        .stat-label {
            color: #4a627a;
            font-size: 0.85rem;
        }

        .grid-main {
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            gap: 28px;
        }

        .card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
            border: 1px solid #eef2f8;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid #edf2f7;
            background: #fefefe;
            font-weight: 600;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header i {
            color: #2c6e9e;
            font-size: 1.3rem;
        }

        .form-add-task {
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-group label {
            font-weight: 500;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #4a5b79;
        }

        input, select, textarea {
            padding: 12px 14px;
            border-radius: 18px;
            border: 1.5px solid #e2e8f0;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            transition: 0.2s;
            background: #fff;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2c6e9e;
            box-shadow: 0 0 0 3px rgba(44,110,158,0.2);
        }

        .btn-primary {
            background: #1e4a76;
            border: none;
            padding: 12px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary:hover {
            background: #0f3a5c;
            transform: scale(0.98);
        }

        .task-list {
            max-height: 460px;
            overflow-y: auto;
            padding: 8px 0;
        }

        .task-item {
            padding: 16px 20px;
            border-bottom: 1px solid #ecf3f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .task-item:hover {
            background: #fafdff;
        }

        .task-info {
            flex: 2;
        }

        .task-title {
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .task-meta {
            font-size: 0.7rem;
            color: #5f7f9e;
            margin-top: 6px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-pending { background: #fff3e0; color: #b45309; }
        .badge-progress { background: #e0f2fe; color: #0c4a6e; }
        .badge-completed { background: #e0f2e9; color: #2b6e3c; }

        .task-actions {
            display: flex;
            gap: 10px;
        }

        .icon-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 6px;
            border-radius: 30px;
            color: #5d6f8f;
        }

        .icon-btn:hover {
            background: #eef3fc;
            color: #1e4a76;
        }

        .calendar-preview {
            padding: 16px 20px;
            max-height: 600px;
            overflow-y: auto;
        }

        .week-header {
            font-weight: 700;
            font-size: 0.85rem;
            padding: 12px 0 8px;
            border-bottom: 2px solid #e2edf7;
            color: #2c5a7a;
        }

        .day-tasks {
            margin: 12px 0;
            border-left: 3px solid #cbdde9;
            padding-left: 14px;
        }

        .day-name {
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 6px;
            display: flex;
            gap: 12px;
            align-items: baseline;
        }

        .day-name span:first-child {
            text-transform: uppercase;
            background: #ecf5fc;
            padding: 2px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
        }

        .mini-task {
            background: #f8fafd;
            border-radius: 14px;
            padding: 8px 12px;
            margin: 6px 0;
            font-size: 0.8rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .empty-day {
            font-size: 0.7rem;
            color: #8ba0bc;
            font-style: italic;
            padding: 4px 0;
        }

        @media (max-width: 780px) {
            .grid-main {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            body {
                padding: 14px;
            }
            .header-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            .stats-badge {
                width: 100%;
                justify-content: space-between;
            }
        }

        footer {
            margin-top: 40px;
            text-align: center;
            font-size: 0.75rem;
            color: #7c8ea0;
        }

        .error-message {
            background: #fee;
            border-left: 4px solid #e53e3e;
            padding: 10px;
            margin: 10px;
            border-radius: 8px;
            color: #c00;
        }
    </style>
</head>
<body>
<div class="dashboard">
    <div class="header-card">
        <div class="title-section">
            <h1><i class="fas fa-tasks"></i> Mr Ndlovu's TaskFlow</h1>
            <p>Organize · Monitor · Lead with clarity</p>
        </div>
        <div class="stats-badge" id="statsPanel">
            <div class="stat"><span class="stat-number" id="totalTasks">0</span><span class="stat-label">Total</span></div>
            <div class="stat"><span class="stat-number" id="pendingTasks">0</span><span class="stat-label">Pending</span></div>
            <div class="stat"><span class="stat-number" id="completedTasks">0</span><span class="stat-label">Done</span></div>
        </div>
    </div>

    <div class="grid-main">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i> Create new responsibility
            </div>
            <div class="form-add-task">
                <div class="input-group">
                    <label><i class="far fa-edit"></i> Task Title</label>
                    <input type="text" id="taskTitle" placeholder="e.g., Review academic audit, Staff meeting ...">
                </div>
                <div class="input-group">
                    <label><i class="far fa-calendar-alt"></i> Due Date</label>
                    <input type="date" id="taskDueDate">
                </div>
                <div class="input-group">
                    <label><i class="fas fa-flag"></i> Priority</label>
                    <select id="taskPriority">
                        <option value="High">🔴 High</option>
                        <option value="Medium">🟠 Medium</option>
                        <option value="Low">🟢 Low</option>
                    </select>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-clock"></i> Weekday (for calendar view)</label>
                    <select id="taskWeekday">
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                        <option value="Sunday">Sunday</option>
                    </select>
                    <small>Assign to a specific day in weekly planner</small>
                </div>
                <button class="btn-primary" id="addTaskBtn"><i class="fas fa-save"></i> Create Task</button>
            </div>
            <div class="card-header" style="border-top: 1px solid #edf2f7;">
                <i class="fas fa-list-ul"></i> Active tasks · progress tracker
            </div>
            <div id="tasksContainer" class="task-list">
                <div style="padding: 30px; text-align: center; color: #8ba0bc;">Loading tasks...</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-calendar-week"></i> Academic Weekly Planner
                <span style="font-size: 0.7rem; font-weight: normal; margin-left: auto;">📅 Task distribution</span>
            </div>
            <div class="calendar-preview" id="weeklyCalendar">
                Loading calendar...
            </div>
        </div>
    </div>
    <footer>
        <i class="fas fa-chalkboard-teacher"></i> Principal's Office — realtime task management & accountability
    </footer>
</div>

<script>
    const API_URL = 'task_manager_api.php';

    async function loadAllTasks() {
        try {
            console.log('Loading tasks...');
            const response = await fetch(`${API_URL}?action=fetch`);
            const text = await response.text();
            console.log('Raw response:', text);
            
            let tasks;
            try {
                tasks = JSON.parse(text);
            } catch(e) {
                console.error('JSON parse error:', e);
                document.getElementById('tasksContainer').innerHTML = `<div class="error-message">⚠️ Server error: ${text.substring(0, 200)}</div>`;
                return;
            }
            
            if (tasks.error) {
                document.getElementById('tasksContainer').innerHTML = `<div class="error-message">⚠️ ${tasks.error}</div>`;
                return;
            }
            
            renderTaskList(tasks);
            renderWeeklyCalendar(tasks);
            updateStats(tasks);
        } catch (err) {
            console.error('Fetch error:', err);
            document.getElementById('tasksContainer').innerHTML = '<div class="error-message">⚠️ Error connecting to server. Make sure PHP is running and the API file exists.</div>';
        }
    }

    function updateStats(tasks) {
        const total = tasks.length;
        const pendingCount = tasks.filter(t => t.status !== 'Completed').length;
        const completedCount = tasks.filter(t => t.status === 'Completed').length;
        document.getElementById('totalTasks').innerText = total;
        document.getElementById('pendingTasks').innerText = pendingCount;
        document.getElementById('completedTasks').innerText = completedCount;
    }

    function renderTaskList(tasks) {
        const container = document.getElementById('tasksContainer');
        if (!tasks.length) {
            container.innerHTML = '<div style="padding: 28px; text-align: center; color: #8ba0bc;"><i class="fas fa-check-circle"></i> No tasks yet. Create one!</div>';
            return;
        }
        let html = '';
        tasks.forEach(task => {
            let statusClass = '';
            if (task.status === 'Pending') statusClass = 'badge-pending';
            else if (task.status === 'In Progress') statusClass = 'badge-progress';
            else statusClass = 'badge-completed';
            
            let priorityIcon = task.priority === 'High' ? '🔴' : (task.priority === 'Medium' ? '🟠' : '🟢');
            html += `
                <div class="task-item" data-id="${task.id}">
                    <div class="task-info">
                        <div class="task-title">
                            ${priorityIcon} <strong>${escapeHtml(task.title)}</strong>
                            <span class="badge ${statusClass}">${task.status}</span>
                        </div>
                        <div class="task-meta">
                            <span><i class="far fa-calendar"></i> Due: ${task.due_date || 'Not set'}</span>
                            <span><i class="fas fa-flag"></i> ${task.priority}</span>
                            <span><i class="fas fa-sun"></i> ${task.weekday}</span>
                        </div>
                    </div>
                    <div class="task-actions">
                        <select class="status-select" data-id="${task.id}" style="padding:6px 8px; border-radius:30px; font-size:0.7rem;">
                            <option value="Pending" ${task.status === 'Pending' ? 'selected' : ''}>Pending</option>
                            <option value="In Progress" ${task.status === 'In Progress' ? 'selected' : ''}>In Progress</option>
                            <option value="Completed" ${task.status === 'Completed' ? 'selected' : ''}>Completed</option>
                        </select>
                        <button class="icon-btn delete-task" data-id="${task.id}"><i class="fas fa-trash-alt"></i></button>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
        
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', async (e) => {
                const taskId = select.getAttribute('data-id');
                const newStatus = select.value;
                await updateTaskStatus(taskId, newStatus);
                loadAllTasks();
            });
        });
        
        document.querySelectorAll('.delete-task').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                const taskId = btn.getAttribute('data-id');
                if(confirm('Remove this task from the system?')) {
                    await deleteTaskById(taskId);
                    loadAllTasks();
                }
            });
        });
    }
    
    async function updateTaskStatus(id, status) {
        const formData = new FormData();
        formData.append('action', 'update_status');
        formData.append('id', id);
        formData.append('status', status);
        await fetch(API_URL, { method: 'POST', body: formData });
    }
    
    async function deleteTaskById(id) {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);
        await fetch(API_URL, { method: 'POST', body: formData });
    }
    
    function renderWeeklyCalendar(tasks) {
        const weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        const calendarDiv = document.getElementById('weeklyCalendar');
        let html = `<div class="week-header"><i class="fas fa-chalkboard"></i> Weekly overview (tasks by day)</div>`;
        
        for(let day of weekDays) {
            const activeTasks = tasks.filter(t => t.weekday === day && t.status !== 'Completed');
            html += `<div class="day-tasks">
                        <div class="day-name">
                            <span><i class="far fa-calendar-check"></i> ${day}</span>
                            <span style="font-size:0.7rem;">${activeTasks.length} active</span>
                        </div>`;
            if(activeTasks.length === 0) {
                html += `<div class="empty-day">✨ No pending tasks · all clear</div>`;
            } else {
                activeTasks.forEach(task => {
                    let priorityShort = task.priority === 'High' ? '🔥' : (task.priority === 'Medium' ? '⚡' : '🍃');
                    html += `<div class="mini-task">
                                <span><strong>${priorityShort} ${escapeHtml(task.title)}</strong> <span style="font-size:0.7rem;">(${task.status})</span></span>
                                <span style="font-size:0.7rem;">📅 ${task.due_date || '—'}</span>
                            </div>`;
                });
            }
            html += `</div>`;
        }
        calendarDiv.innerHTML = html;
    }
    
    async function addTask(title, dueDate, priority, weekday) {
        if(!title.trim()) {
            alert("Task title required");
            return false;
        }
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('title', title);
        formData.append('due_date', dueDate);
        formData.append('priority', priority);
        formData.append('weekday', weekday);
        formData.append('status', 'Pending');
        
        try {
            const response = await fetch(API_URL, { method: 'POST', body: formData });
            const result = await response.json();
            return result.success === true;
        } catch(e) {
            console.error('Add task error:', e);
            return false;
        }
    }
    
    function escapeHtml(str) {
        if(!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }
    
    document.getElementById('addTaskBtn').addEventListener('click', async () => {
        const title = document.getElementById('taskTitle').value.trim();
        const dueDate = document.getElementById('taskDueDate').value;
        const priority = document.getElementById('taskPriority').value;
        const weekday = document.getElementById('taskWeekday').value;
        if(!title) {
            alert("Please enter task description");
            return;
        }
        const success = await addTask(title, dueDate, priority, weekday);
        if(success) {
            document.getElementById('taskTitle').value = '';
            document.getElementById('taskDueDate').value = '';
            loadAllTasks();
        } else {
            alert("Error adding task. Check console for details.");
        }
    });
    
    // Load tasks on page load
    loadAllTasks();
</script>
</body>
</html>