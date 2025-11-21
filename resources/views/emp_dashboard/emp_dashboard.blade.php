@extends('layout.main')
@section('title', 'Employee Dashboard')

@section('main')
<!-- Import Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<!-- Import Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
<!-- Import Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- Import AOS (Animate On Scroll) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3f37c9;
        --accent: #f72585;
        --dark: #1a1a2e;
        --light: #f8f9fa;
        --success: #4cc9f0;
        --warning: #f8961e;
        --danger: #ef233c;
        --gray: #6c757d;

        --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
        --shadow-lg: 0 10px 25px rgba(0,0,0,0.1), 0 5px 10px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 40px rgba(0,0,0,0.15), 0 10px 10px rgba(0,0,0,0.05);

        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

     /* Global Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    @keyframes slideInLeft {
        from { transform: translateX(-100px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7ff;
        color: var(--dark);
        line-height: 1.6;
    }

 .news-alert-container {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 24px;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.news-alert-container:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.news-alert-header {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
    color: white;
    position: relative;
}

.alert-icon {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    animation: pulse 2s infinite;
}

.alert-icon svg {
    width: 100%;
    height: 100%;
    fill: white;
}

.alert-title {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.alert-indicator {
    margin-left: auto;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #f72585;
    box-shadow: 0 0 0 4px rgba(247, 37, 133, 0.3);
    animation: pulse 1.5s infinite;
}

.news-alert-scroller {
    max-height: 200px;
    overflow-y: auto;
    padding: 0;
    scrollbar-width: thin;
    scrollbar-color: #4361ee #f1f1f1;
}

.news-alert-scroller::-webkit-scrollbar {
    width: 6px;
}

.news-alert-scroller::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.news-alert-scroller::-webkit-scrollbar-thumb {
    background-color: #4361ee;
    border-radius: 3px;
}

.news-alert-track {
    display: flex;
    flex-direction: column;
}

.news-alert-item {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    background: white;
}

.news-alert-item:last-child {
    border-bottom: none;
}

.news-alert-item:hover {
    background: #f8f9fa;
    transform: translateX(5px);
}

.alert-badge {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ef233c;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 14px;
    flex-shrink: 0;
}

.alert-message {
    flex: 1;
    font-size: 0.95rem;
    color: #2b2d42;
}

.alert-message strong {
    font-weight: 500;
}

.alert-time {
    margin-left: 16px;
    font-size: 0.8rem;
    color: #6c757d;
    white-space: nowrap;
}

/* Animations */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.news-alert-item {
    animation: slideIn 0.5s ease-out forwards;
    opacity: 0;
}

.news-alert-item:nth-child(1) { animation-delay: 0.1s; }
.news-alert-item:nth-child(2) { animation-delay: 0.2s; }
.news-alert-item:nth-child(3) { animation-delay: 0.3s; }
.news-alert-item:nth-child(4) { animation-delay: 0.4s; }
.news-alert-item:nth-child(5) { animation-delay: 0.5s; }

/* Modern Profile Card */
.modern-profile-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s ease;
}

.modern-profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
}

.profile-header {
    padding: 25px;
    color: white;
    position: relative;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 2;
}

.profile-meta {
    flex: 1;
}

.employee-name {
    font-size: 1.8rem;
    font-weight: 600;
    margin: 0 0 10px 0;
}

.employment-info {
    display: flex;
    gap: 12px;
}

.appointment-badge, .project-badge {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.2);
    padding: 10px 20px;
    border-radius: 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.appointment-badge:hover, .project-badge:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

.profile-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.id-reveal-btn {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    border-radius: 20px;
    padding: 8px 16px;
    color: white;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
}

.id-reveal-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

.id-display {
    background: rgba(255, 255, 255, 0.15);
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 600;
    display: none;
}

.profile-body {
    display: flex;
    padding: 30px;
    gap: 30px;
}

.profile-image-container {
    position: relative;
    width: 180px;
    height: 180px;
    flex-shrink: 0;
}

.profile-image {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.profile-image:hover {
    transform: scale(1.05);
}

.designation-badge {
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    background: #4cc9f0;
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.profile-details {
    flex: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.detail-section {
    background: #f9fafc;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.detail-section:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.section-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.section-header i {
    color: #4361ee;
    font-size: 24px;
}

.section-header h3 {
    margin: 0;
  font-size: 1.5rem;
    font-weight: 500;
    color: #2b2d42;
}

.section-content {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
}

.detail-label {
    font-weight: 500;
    color: #6c757d;
}

.detail-value {
    font-weight: 600;
    color: #2b2d42;
    text-align: right;
}

.detail-value small {
    font-weight: 400;
    color: #6c757d;
    font-size: 0.85rem;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}

.status-badge.success {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-badge.danger {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

/* Animations */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.pulse-animation {
    animation: pulse 2s infinite;
}

/* Responsive */
@media (max-width: 992px) {
    .profile-body {
        flex-direction: column;
        align-items: center;
    }

    .profile-details {
        grid-template-columns: 1fr;
        width: 100%;
    }

    .header-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .employment-info {
        flex-wrap: wrap;
    }
}

@media (max-width: 576px) {
    .profile-header {
        padding: 20px;
    }

    .profile-body {
        padding: 20px;
    }

    .profile-image-container {
        width: 140px;
        height: 140px;
    }
}

   .modern-leave-card {
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  overflow: hidden;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  margin-bottom: 24px;
}

.modern-leave-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.card-header {
  display: flex;
  align-items: center;
  padding: 16px 24px;
  background: #4361ee;
  color: white;
}

.header-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 12px;
  background: rgba(255, 255, 255, 0.2);
  width: 36px;
  height: 36px;
  border-radius: 50%;
  transition: transform 0.3s ease;
}

.modern-leave-card:hover .header-icon {
  transform: rotate(15deg);
}

.card-header h3 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 500;
}

.spacer {
  flex-grow: 1;
}

.card-content {
  padding: 16px;
}

.leave-row {
  display: flex;
  align-items: center;
  padding: 12px 8px;
  border-radius: 8px;
  transition: all 0.2s ease;
  margin-bottom: 8px;
}

.leave-row:hover {
  background: rgba(67, 97, 238, 0.05);
}

.leave-type {
  display: flex;
  align-items: center;
  flex: 1;
  font-size: 17px;
  font-weight: 600;
  min-width: 180px;
}

.leave-type .material-icons {
  color: #4361ee;
  margin-right: 12px;
  font-size: 24px;
  transition: all 0.3s ease;
}

.leave-row:hover .leave-type .material-icons {
  color: #3a56d4;
  transform: scale(1.1);
}

.leave-stats {
  display: flex;
  gap: 12px;
}

.stat-box {
  display: flex;
  flex-direction: column;
  align-items: center;
  min-width: 175px;
  padding: 14px 12px;
  border-radius: 8px;
  background: rgba(0, 0, 0, 0.02);
  transition: all 0.3s ease;
}

.leave-row:hover .stat-box {
  background: rgba(67, 97, 238, 0.08);
}

.stat-box.highlight {
  background: rgba(76, 201, 240, 0.1);
}

.stat-box.warning {
  background: rgba(248, 150, 30, 0.1);
}

.stat-value {
  font-weight: 700;
  font-size: 1.1rem;
  color: #2b2d42;
}

.stat-box.highlight .stat-value {
  color: #4cc9f0;
}

.stat-box.warning .stat-value {
  color: #f8961e;
}

.stat-label {
  font-size: 1rem;
  color: #6c757d;
  margin-top: 2px;
  font-weight: 400;
}

/* Animation for rows */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.leave-row {
  animation: fadeInUp 0.5s ease-out forwards;
  opacity: 0;
}

.leave-row:nth-child(1) { animation-delay: 0.1s; }
.leave-row:nth-child(2) { animation-delay: 0.2s; }
.leave-row:nth-child(3) { animation-delay: 0.3s; }
.leave-row:nth-child(4) { animation-delay: 0.4s; }


.attendance-timeline-container {
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
  overflow: hidden;
  margin-bottom: 32px;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.attendance-timeline-container:hover {
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
}

.timeline-header {
  background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
  color: white;
  padding: 20px 24px;
  position: relative;
}

.header-content {
  display: flex;
  align-items: center;
  gap: 16px;
}

.icon-container {
  background: rgba(255, 255, 255, 0.2);
  width: 48px;
  height: 48px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.attendance-timeline-container:hover .icon-container {
  transform: rotate(15deg);
}

.icon-container i {
  font-size: 24px;
}

.timeline-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 500;
  flex-grow: 1;
}

.month-indicator {
  position: absolute;
  right: 24px;
  bottom: -18px;
  background: white;
  padding: 8px 16px;
  border-radius: 24px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  font-weight: 500;
  color: #4361ee;
  z-index: 2;
}

.timeline-scroller {
  padding: 32px 24px;
  max-height: 500px;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: #4361ee #f0f2ff;
}

.timeline-scroller::-webkit-scrollbar {
  width: 6px;
}

.timeline-scroller::-webkit-scrollbar-track {
  background: #f0f2ff;
  border-radius: 3px;
}

.timeline-scroller::-webkit-scrollbar-thumb {
  background-color: #4361ee;
  border-radius: 3px;
}

.timeline-card {
  display: flex;
  position: relative;
  margin-bottom: 24px;
  transition: all 0.3s ease;
}

.timeline-card:last-child {
  margin-bottom: 0;
}

.timeline-card:hover {
  transform: translateX(8px);
}

.date-badge {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-width: 60px;
  height: 60px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  margin-right: 20px;
  z-index: 1;
  flex-shrink: 0;
}

.day {
  font-size: 0.75rem;
  font-weight: 500;
  color: #6c757d;
  text-transform: uppercase;
}

.date {
  font-size: 1.5rem;
  font-weight: 600;
  color: #2b2d42;
  line-height: 1;
}

.timeline-content {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  padding: 16px;
  flex-grow: 1;
  display: flex;
  align-items: center;
  position: relative;
}

.time-info {
  display: flex;
  gap: 24px;
  margin-right: 24px;
}

.time-slot {
  display: flex;
  align-items: center;
  gap: 8px;
}

.time-slot i {
  color: #6c757d;
  font-size: 20px;
}

.time-slot span {
  font-weight: 500;
  color: #2b2d42;
}

.roster-info {
  flex-grow: 1;
}

.roster-time {
  background: rgba(67, 97, 238, 0.1);
  color: #4361ee;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 500;
}

.status-indicator {
  margin-left: 24px;
  display: flex;
  flex-direction: column;
  align-items: center;
  min-width: 80px;
}

.status-bubble {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 4px;
}

.status-bubble i {
  font-size: 20px;
  color: white;
}

.status-label {
  font-size: 0.75rem;
  font-weight: 500;
  text-align: center;
}

/* Status Colors */
.present .status-bubble { background: #4cc9f0; }
.absent .status-bubble { background: #ef233c; }
.earned-leave .status-bubble { background: #3a56d4; }
.day-off .status-bubble { background: #7209b7; }
.casual-leave .status-bubble { background: #f8961e; }
.short-leave .status-bubble { background: #b5179e; }
.extra_days .status-bubble { background: #4361ee; }
.holiday .status-bubble { background: #f72585; }

.timeline-connector {
  position: absolute;
  left: 30px;
  top: 60px;
  bottom: -24px;
  width: 2px;
  background: rgba(67, 97, 238, 0.2);
  z-index: 0;
}

.timeline-card:last-child .timeline-connector {
  display: none;
}

/* Weekend styling */
.timeline-card.weekend .date-badge {
  background: #f8f9fa;
}

.timeline-card.weekend .date {
  color: #4361ee;
}

/* Animations */
@keyframes fadeInSlide {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.timeline-card {
  animation: fadeInSlide 0.5s ease-out forwards;
  opacity: 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .timeline-content {
    flex-direction: column;
    align-items: flex-start;
  }

  .time-info {
    margin-bottom: 12px;
    margin-right: 0;
  }

  .roster-info {
    margin-bottom: 12px;
  }

  .status-indicator {
    margin-left: 0;
    flex-direction: row;
    align-items: center;
    gap: 8px;
  }

  .status-label {
    margin-bottom: 0;
  }
}

.month-divider {
    position: relative;
    width: 100%;
    padding: 8px 16px;
    background: rgba(67, 97, 238, 0.1);
    margin: 16px 0;
    border-left: 4px solid #4361ee;
  }

  .month-divider span {
    font-weight: 500;
    color: #4361ee;
    font-size: 0.9rem;
  }


  .teacher-dashboard-container {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    margin-bottom: 30px;
    transition: all 0.3s ease;
}

.teacher-dashboard-container:hover {
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
}

.dashboard-header {
    position: relative;
    padding: 25px 30px;
    background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
    color: white;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 2;
}

.title-group {
    display: flex;
    align-items: center;
    gap: 15px;
}

.icon-wrapper {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-wrapper svg {
    width: 24px;
    height: 24px;
    fill: white;
}

.dashboard-header h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.submit-questions-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.15);
    color: white;
    padding: 10px 20px;
    border-radius: 30px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.submit-questions-btn svg {
    width: 18px;
    height: 18px;
    fill: white;
}

.submit-questions-btn:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.header-decoration {
    position: absolute;
    bottom: -20px;
    left: 0;
    right: 0;
    height: 40px;
    background: white;
    border-radius: 20px 20px 0 0;
    z-index: 1;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    padding: 30px;
}

.dashboard-card {
    position: relative;
    background: white;
    border-radius: 12px;
    padding: 25px;
    text-decoration: none;
    color: #2b2d42;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
    transition: all 0.3s ease;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.03);
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    color: #4361ee;
}

.card-icon {
    width: 50px;
    height: 50px;
    background: rgba(67, 97, 238, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.dashboard-card:hover .card-icon {
    background: #4361ee;
    transform: rotate(5deg) scale(1.1);
}

.card-icon svg {
    width: 24px;
    height: 24px;
    fill: #4361ee;
    transition: all 0.3s ease;
}

.dashboard-card:hover .card-icon svg {
    fill: white;
}

.dashboard-card h3 {
    margin: 0 0 10px 0;
    font-size: 1.2rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.dashboard-card p {
    margin: 0;
    font-size: 0.9rem;
    color: #6c757d;
    transition: all 0.3s ease;
}

.dashboard-card:hover p {
    color: #4361ee;
}

.card-hover-effect {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #4361ee 0%, #4cc9f0 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.5s ease;
}

.dashboard-card:hover .card-hover-effect {
    transform: scaleX(1);
}


/* Responsive */
@media (max-width: 768px) {
    .dashboard-grid {
        grid-template-columns: 1fr 1fr;
    }

    .header-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .submit-questions-btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-header {
        padding: 20px;
    }

    .dashboard-grid {
        padding: 20px;
    }
}
</style>

<!-- Initialize AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    });
</script>

<div class="container-fluid py-4" style="padding: 0;">

    <div class="news-alert-container" data-aos="fade-down">
    <div class="news-alert-header">
        <div class="alert-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path d="M11 7h2v2h-2zm0 4h2v6h-2zm1-9C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
            </svg>
        </div>
        <h4 class="alert-title">Important Announcements</h4>
        <div class="alert-indicator"></div>
    </div>

    <div class="news-alert-scroller">
        <div class="news-alert-track">
            <div class="news-alert-item" data-aos="fade-right">
                <div class="alert-badge">!</div>
                <div class="alert-message">
                    <strong>If your password less than 8 character,please change your password.</strong>
                </div>
            </div>
            <div class="news-alert-item" data-aos="fade-right">
                <div class="alert-badge">!</div>
                <div class="alert-message">
                    <strong>Welcome to Edu Cloud.</strong>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Enhanced Employee Profile Card -->
    <div class="modern-profile-card" data-aos="fade-up">
        <!-- Profile Header -->
        <div class="profile-header" style="background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);">
            <div class="header-content">
                <div class="profile-meta">
                    <h2 class="employee-name">{{ $user_profile->emp_name }}</h2>
                    <div class="employment-info">
                        <div class="appointment-badge">
                            <i class="material-icons"></i>
                            <span style="margin-left: -7px;">{{ $user_profile->appointment_nature }}</span>
                        </div>
                        <div class="project-badge">
                            <i class="material-icons"></i>
                            <span style="margin-left: -7px;">{{ $user_profile->project }}</span>
                        </div>
                    </div>
                </div>
                {{-- <div class="profile-actions">
                    <button id="show-id" class="id-reveal-btn">
                        <i class="material-icons">badge</i>
                        <span>Show ID</span>
                    </button>
                    <span id="emp-id" class="id-display">{{ $user_profile->emp_id }}</span>
                </div> --}}
            </div>
        </div>

        <!-- Profile Body -->
        <div class="profile-body">
            <div class="profile-image-container">
                <img class="profile-image"
                     src="{{ file_exists(public_path('profile_images/' . $user_profile->emp_id . '.jpg')) ? url('public/profile_images/' . $user_profile->emp_id . '.jpg') : url('public/profile_images/dummy.jpg') }}"
                     alt="Profile Image">
                <div class="designation-badge">
                    {{ $user_profile->designation }}
                </div>
            </div>

            <div class="profile-details">
                <!-- Personal Info Section -->
                <div class="detail-section">
                    <div class="section-header">
                        <i class="material-icons"></i>
                        <h3>Personal Details</h3>
                    </div>
                    <div class="section-content">
                        <div class="detail-row">
                            <span class="detail-label">Employee ID</span>
                            <span class="detail-value">{{ $user_profile->emp_id }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Father</span>
                            <span class="detail-value">{{ $user_profile->father_name }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">CNIC</span>
                            <span class="detail-value">{{ $user_profile->nic }} <small>(Expires: {{ date('d M Y', strtotime($user_profile->nic_expiry_date)) }})</small></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Phone</span>
                            <span class="detail-value">{{ $user_profile->cell_no }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Address</span>
                            <span class="detail-value">{{ $user_profile->current_address }}</span>
                        </div>
                    </div>
                </div>

                <!-- Employment Info Section -->
                <div class="detail-section">
                    <div class="section-header">
                        <i class="material-icons"></i>
                        <h3>Employment Details</h3>
                    </div>
                    <div class="section-content">
                        <div class="detail-row">
                            <span class="detail-label">Joining Date</span>
                            <span class="detail-value">{{ isset($user_profile->initial_joining_date) ? date('d M Y', strtotime($user_profile->initial_joining_date)) : '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Department</span>
                            <span class="detail-value">{{ $user_profile->department_name }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Head of Dept</span>
                            <span class="detail-value">{{ isset($user_profile->hod) ? $user_profile->hod : '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Vaccination</span>
                            <span class="detail-value">
                                @if ($vaccine < 1)
                                    <span class="status-badge danger">
                                        <i class="material-icons"></i>
                                        Not Vaccinated
                                    </span>
                                @else
                                    <span class="status-badge success">
                                        <i class="material-icons"></i>
                                        Vaccinated
                                    </span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Stats Cards -->
<div class="modern-leave-card" data-aos="zoom-in">
  <div class="card-header">
    <div class="header-icon">
      <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24">
        <path d="M200-200v-560h80v560h-80Zm160 0v-560h80v560h-80Zm160 0v-560h80v560h-80Zm160 0v-560h80v560h-80Z"/>
      </svg>
    </div>
    <h3>Leave Balances</h3>
    <div class="spacer"></div>
  </div>

  <div class="card-content">
    <div class="leave-row">
      <div class="leave-type">
        <span style="font-size: 17px;font-weight: 600;">Casual Leave</span>
      </div>
      <div class="leave-stats">
        <div class="stat-box">
          <span class="stat-value">{{ $total_casual_leaves }}</span>
          <span class="stat-label">Total</span>
        </div>
        <div class="stat-box">
          <span class="stat-value">{{ $emp_casual_leaves }}</span>
          <span class="stat-label">Avail</span>
        </div>
        <div class="stat-box highlight">
          <span class="stat-value">{{ $total_casual_leaves - $emp_casual_leaves }}</span>
          <span class="stat-label">Balance</span>
        </div>
        <div class="stat-box warning">
          <span class="stat-value">{{ $emp_pending_casual_leaves }}</span>
          <span class="stat-label">Pending</span>
        </div>
      </div>
    </div>

    <div class="leave-row">
      <div class="leave-type">
        <span style="font-size: 17px;font-weight: 600;">Earned Leave</span>
      </div>
      <div class="leave-stats">
        <div class="stat-box">
          <span class="stat-value">{{ $total_earned_leaves }}</span>
          <span class="stat-label">Total</span>
        </div>
        <div class="stat-box">
          <span class="stat-value">{{ $emp_earned_leaves }}</span>
          <span class="stat-label">Avail</span>
        </div>
        <div class="stat-box highlight">
          <span class="stat-value">{{ $total_earned_leaves - $emp_earned_leaves }}</span>
          <span class="stat-label">Balance</span>
        </div>
        <div class="stat-box warning">
          <span class="stat-value">{{ $emp_pending_earned_leaves }}</span>
          <span class="stat-label">Pending</span>
        </div>
      </div>
    </div>

    @if ($user_profile->designation == 'Lecturer' || $user_profile->designation == 'Junior Lecturer' ||
         $user_profile->designation == 'Senior Lecturer' || $user_profile->designation == 'Professor' ||
         $user_profile->designation == 'Associate Professor' || $user_profile->designation == 'Assistant Professor')
    <div class="leave-row">
      <div class="leave-type">
        <span class="material-icons"></span>
        <span>Duty Leave</span>
      </div>
      <div class="leave-stats">
        <div class="stat-box">
          <span class="stat-value">{{ $total_duty_leaves }}</span>
          <span class="stat-label">Total</span>
        </div>
        <div class="stat-box">
          <span class="stat-value">{{ $emp_duty_leaves }}</span>
          <span class="stat-label">Avail</span>
        </div>
        <div class="stat-box highlight">
          <span class="stat-value">{{ $total_duty_leaves - $emp_duty_leaves }}</span>
          <span class="stat-label">Balance</span>
        </div>
        <div class="stat-box warning">
          <span class="stat-value">{{ $emp_pending_duty_leaves }}</span>
          <span class="stat-label">Pending</span>
        </div>
      </div>
    </div>
    @endif

    @if ($total_compensatory_leaves > 0)
    <div class="leave-row">
      <div class="leave-type">
        <span class="material-icons"></span>
        <span>Compensatory</span>
      </div>
      <div class="leave-stats">
        <div class="stat-box">
          <span class="stat-value">{{ $total_compensatory_leaves }}</span>
          <span class="stat-label">Total</span>
        </div>
        <div class="stat-box">
          <span class="stat-value">{{ $emp_compensatory_leaves }}</span>
          <span class="stat-label">Avail</span>
        </div>
        <div class="stat-box highlight">
          <span class="stat-value">{{ $total_compensatory_leaves - $emp_compensatory_leaves }}</span>
          <span class="stat-label">Balance</span>
        </div>
        <div class="stat-box warning">
          <span class="stat-value">{{ $emp_pending_compensatory_leaves }}</span>
          <span class="stat-label">Pending</span>
        </div>
      </div>
    </div>
    @endif
  </div>
</div>




 @if ($user_profile->category == 'Teaching' || $user_profile->category == 'Teaching Other')
<div class="teacher-dashboard-container" data-aos="fade-up">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="header-content">
            <div class="title-group">
                <div class="icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/>
                        <path d="M7 12h2v5H7zm4-7h2v12h-2zm4 5h2v7h-2z"/>
                    </svg>
                </div>
                <h2>Teacher Dashboard</h2>
            </div>

            @php
                $model_user = new \App\Models\User();
                $userRights_edit_enrolment_no = $model_user->userhaspermission(10156);
            @endphp

            @if ($userRights_edit_enrolment_no == true)  @endif
            <a href="{{ route('questions-index') }}" class="submit-questions-btn">
                <span>Submit Questions</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                </svg>
            </a>

        </div>
        <div class="header-decoration"></div>
    </div>

    <!-- Dashboard Grid -->
    <div class="dashboard-grid">
        {{-- @if ($online_paper_tab[0]->v_total > 0) --}}
        <a href="{{ route('online-paper') }}" class="dashboard-card" data-aos="zoom-in" data-aos-delay="50">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                </svg>
            </div>
            <h3>Online Paper Submission</h3>
            <p>Submit your online papers in PDF format</p>
            <div class="card-hover-effect"></div>
        </a>
        {{-- @endif --}}

        <a href="{{ route('fest-questions-offerNo-list-by-teacher') }}" target="_blank" class="dashboard-card" data-aos="zoom-in" data-aos-delay="100">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9h-4v4h-2v-4H9V9h4V5h2v4h4v2z"/>
                </svg>
            </div>
            <h3>Enter Questions</h3>
            <p>Add questions to the Q-Bank system</p>
            <div class="card-hover-effect"></div>
        </a>

        <a href="{{ route('online-attendances') }}" target="_blank" class="dashboard-card" data-aos="zoom-in" data-aos-delay="150">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>
            <h3>Student Attendance</h3>
            <p>Record student attendance according to schedule</p>
            <div class="card-hover-effect"></div>
        </a>

        <a href="{{ route('online-exams') }}" target="_blank" class="dashboard-card" data-aos="zoom-in" data-aos-delay="200">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/>
                </svg>
            </div>
            <h3>Enter Exam Marks</h3>
            <p>Record quizzes, assignments, mid and final term marks</p>
            <div class="card-hover-effect"></div>
        </a>

        <a href="{{ route('teacher-classes-taught') }}" target="_blank" class="dashboard-card" data-aos="zoom-in" data-aos-delay="250">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M16 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                </svg>
            </div>
            <h3>Classes Taught</h3>
            <p>View classes taught and remaining classes statistics</p>
            <div class="card-hover-effect"></div>
        </a>

        <a href="{{ route('teacher-classes-schedule') }}" target="_blank" class="dashboard-card" data-aos="zoom-in" data-aos-delay="300">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM9 10H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm-8 4H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2z"/>
                </svg>
            </div>
            <h3>Class Schedule</h3>
            <p>View your class schedule and download materials</p>
            <div class="card-hover-effect"></div>
        </a>

        <a href="{{ route('teacher-exam-schedule') }}" target="_blank" class="dashboard-card" data-aos="zoom-in" data-aos-delay="350">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4zm0 15l3.5-4.5 2.5 3 3.5-4.5 4.5 6H6z"/>
                </svg>
            </div>
            <h3>Exam Schedule</h3>
            <p>View examination schedule for your classes</p>
            <div class="card-hover-effect"></div>
        </a>

        <a href="{{ route('manage-course-content') }}" target="_blank" class="dashboard-card" data-aos="zoom-in" data-aos-delay="400">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/>
                </svg>
            </div>
            <h3>Course Contents</h3>
            <p>Manage and upload course content for students</p>
            <div class="card-hover-effect"></div>
        </a>
    </div>
</div>
@endif
<div class="attendance-timeline-container">
  <div class="timeline-header">
    <div class="header-content">
      <div class="icon-container">
        <i class="material-icons-round">schedule</i>
      </div>
      <h2>Attendance Timeline</h2>
      <div class="view-sheet-btn">
        @if (isset($code))
          <a href="#?id={{ $code }}" class="m-btn m-btn-primary">View Sheet</a>
        @else
          <a href="{{ route('attendance-sheet') }}" class="m-btn m-btn-primary">View Sheet</a>
        @endif
      </div>
    </div>
    {{-- <div class="month-indicator">
      <span class="current-month">{{ date('F Y', strtotime($daily_att_dashboard[0]->attend_date)) }}</span>
    </div> --}}
  </div>

  <div class="timeline-scroller" id="timelineScroller">
    @php
      $currentMonth = null;
    @endphp

    @foreach ($daily_att_dashboard as $key => $att)
      @php
        $monthYear = date('F Y', strtotime($att->attend_date));
        $showMonthDivider = $monthYear !== $currentMonth;
        $currentMonth = $monthYear;
      @endphp

      @if ($showMonthDivider)
        <div class="month-divider" data-month="{{ date('m-Y', strtotime($att->attend_date)) }}">
          <span>{{ $monthYear }}</span>
        </div>
      @endif

      <div class="timeline-card {{ date('l', strtotime($att->attend_date)) == 'Sunday' ? 'weekend' : '' }}"
           data-aos="fade-up"
           data-aos-delay="{{ $key * 50 }}"
           data-month="{{ date('m-Y', strtotime($att->attend_date)) }}">
        <!-- Rest of your timeline card content -->
        <div class="date-badge">
          <div class="day">{{ date('D', strtotime($att->attend_date)) }}</div>
          <div class="date">{{ date('d', strtotime($att->attend_date)) }}</div>
        </div>

        <div class="timeline-content">
          <div class="time-info">
            <div class="time-slot">
              <i class="material-icons-round">login</i>
              <span>{{ $att->current_time_in ?: '--:--' }}</span>
            </div>
            <div class="time-slot">
              <i class="material-icons-round">logout</i>
              <span>{{ $att->current_time_out ?: '--:--' }}</span>
            </div>
          </div>

          <div class="roster-info">
            <span class="roster-time">{{ $att->time_in }} - {{ $att->time_out }}</span>
          </div>

          <div class="status-indicator {{ strtolower(str_replace(' ', '-', $att->attendance_status)) }}">
            <div class="status-bubble">
              @if ($att->attendance_status == 'Present')
                <i class="material-icons-round">check_circle</i>
              @elseif ($att->attendance_status == 'Absent')
                <i class="material-icons-round">cancel</i>
              @elseif ($att->attendance_status == 'Earned Leave')
                <i class="material-icons-round">umbrella</i>
              @elseif ($att->attendance_status == 'Day Off')
                <i class="material-icons-round">nights_stay</i>
              @elseif ($att->attendance_status == 'Casual Leave')
                <i class="material-icons-round">event_busy</i>
              @elseif ($att->attendance_status == 'Short Leave')
                <i class="material-icons-round">timer</i>
              @elseif ($att->attendance_status == 'Extra_days')
                <i class="material-icons-round">add_circle</i>
              @elseif ($att->attendance_status == 'Holiday')
                <i class="material-icons-round">celebration</i>
              @else
                <i class="material-icons-round">help</i>
              @endif
            </div>
            <span class="status-label">{{ $att->attendance_status }}</span>
          </div>
        </div>

        <div class="timeline-connector"></div>
      </div>
    @endforeach
  </div>
</div>
</div>

<!-- ID Reveal Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const timelineScroller = document.getElementById('timelineScroller');
  const monthIndicator = document.querySelector('.month-indicator .current-month');
  const monthDividers = document.querySelectorAll('.month-divider');
  const timelineCards = document.querySelectorAll('.timeline-card');

  // Create an Intersection Observer to detect when months come into view
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const monthYear = entry.target.dataset.month;
        const [month, year] = monthYear.split('-');
        const monthNames = ["January", "February", "March", "April", "May", "June",
          "July", "August", "September", "October", "November", "December"];
        const monthName = monthNames[parseInt(month) - 1];

        // Update the month indicator
        monthIndicator.textContent = `${monthName} ${year}`;
      }
    });
  }, {
    threshold: 0.5,
    rootMargin: '-50px 0px -50px 0px' // Adjust this to fine-tune when the month changes
  });

  monthDividers.forEach(divider => {
    observer.observe(divider);
  });

  if (timelineCards.length > 0) {
    observer.observe(timelineCards[0]);
  }
});


   document.addEventListener('DOMContentLoaded', function() {
    // ID reveal functionality
    const showIdBtn = document.getElementById('show-id');
    const empIdSpan = document.getElementById('emp-id');

    showIdBtn.addEventListener('click', function() {
        if (empIdSpan.style.display === 'inline-flex') {
            empIdSpan.style.display = 'none';
            showIdBtn.querySelector('span').textContent = 'Show ID';
        } else {
            empIdSpan.style.display = 'inline-flex';
            showIdBtn.querySelector('span').textContent = 'Hide ID';
        }
    });

    // Auto-scrolling ticker
    const tickerItems = document.querySelector('.ticker-items');
    if (tickerItems) {
        let scrollPosition = 0;
        const scrollTicker = () => {
            scrollPosition += 0.5;
            if (scrollPosition >= tickerItems.scrollHeight / 2) {
                scrollPosition = 0;
            }
            tickerItems.scrollTop = scrollPosition;
            requestAnimationFrame(scrollTicker);
        };
        requestAnimationFrame(scrollTicker);
    }
});

document.addEventListener('DOMContentLoaded', function() {
    // Auto-scroll functionality
    const scroller = document.querySelector('.news-alert-scroller');
    if (scroller) {
        let scrollDirection = 1;
        let scrollPosition = 0;
        const scrollSpeed = 0.5;

        const autoScroll = () => {
            const maxScroll = scroller.scrollHeight - scroller.clientHeight;

            if (scrollPosition >= maxScroll) {
                scrollDirection = -1;
            } else if (scrollPosition <= 0) {
                scrollDirection = 1;
            }

            scrollPosition += scrollSpeed * scrollDirection;
            scroller.scrollTop = scrollPosition;

            requestAnimationFrame(autoScroll);
        };

        // Start auto-scroll after 3 seconds
        setTimeout(autoScroll, 3000);

        // Pause on hover
        scroller.addEventListener('mouseenter', () => {
            scrollSpeed = 0;
        });

        scroller.addEventListener('mouseleave', () => {
            scrollSpeed = 0.5;
        });
    }
});
</script>
@endsection
