document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
    setInterval(loadNotifications, 30000);
});

function loadNotifications() {
    const notifBadge = document.getElementById('notification-badge');
    if (!notifBadge) return;
    
    fetch('/zat/api/get_notifications.php')
        .then(response => response.json())
        .then(data => {
            if (data.unread_count > 0) {
                notifBadge.textContent = data.unread_count;
                notifBadge.style.display = 'inline';
            } else {
                notifBadge.style.display = 'none';
            }
        })
        .catch(error => console.error('Error loading notifications:', error));
}

function markNotificationRead(notificationId) {
    fetch('/zat/api/mark_notification_read.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ notification_id: notificationId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadNotifications();
        }
    })
    .catch(error => console.error('Error:', error));
}

function confirmDelete(message) {
    return confirm(message || 'هل أنت متأكد من الحذف؟');
}

function showLoader() {
    const loader = document.createElement('div');
    loader.className = 'loader';
    loader.id = 'page-loader';
    document.body.appendChild(loader);
}

function hideLoader() {
    const loader = document.getElementById('page-loader');
    if (loader) {
        loader.remove();
    }
}

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

function sendMessage(caseId) {
    const messageText = document.getElementById('message-text').value;
    if (!messageText.trim()) return;
    
    fetch('/zat/api/send_message.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            case_id: caseId,
            message: messageText
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('message-text').value = '';
            loadMessages(caseId);
        } else {
            alert('فشل إرسال الرسالة');
        }
    })
    .catch(error => console.error('Error:', error));
}

function loadMessages(caseId) {
    fetch(`/zat/api/get_messages.php?case_id=${caseId}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('messages-container');
            if (!container) return;
            
            container.innerHTML = '';
            
            data.messages.forEach(msg => {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${msg.is_sender ? 'sent' : 'received'}`;
                messageDiv.innerHTML = `
                    <div>${msg.message_text}</div>
                    <div class="message-time">${msg.sent_at}</div>
                `;
                container.appendChild(messageDiv);
            });
            
            container.scrollTop = container.scrollHeight;
        })
        .catch(error => console.error('Error:', error));
}

function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toUpperCase();
    const table = document.getElementById(tableId);
    const tr = table.getElementsByTagName('tr');
    
    for (let i = 1; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < td.length; j++) {
            if (td[j]) {
                const txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        tr[i].style.display = found ? '' : 'none';
    }
}

function submitAssessment(assessmentId) {
    const form = document.getElementById('assessment-form');
    const formData = new FormData(form);
    
    fetch('/zat/api/submit_assessment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('تم إرسال التقييم بنجاح');
            window.location.href = '/zat/client/assessments.php';
        } else {
            alert('فشل إرسال التقييم');
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateGameScore(gameId, score, timeTaken) {
    fetch('/zat/api/save_game_score.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            game_id: gameId,
            score: score,
            time_taken: timeTaken
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Score saved successfully');
        }
    })
    .catch(error => console.error('Error:', error));
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const preview = document.getElementById('image-preview');
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function printDiv(divId) {
    const printContents = document.getElementById(divId).innerHTML;
    const originalContents = document.body.innerHTML;
    
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
