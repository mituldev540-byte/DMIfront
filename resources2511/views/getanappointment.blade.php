@extends('front-section.app')
@section('main-content')
@php
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  :root {
    --accent: #278ddb;
    --accent-light: #e8f0fe;
    --accent-mid: #3b82f6;
    --dark: #0f172a;
    --mid: #475569;
    --light: #94a3b8;
    --border: #e2e8f0;
    --bg: #f8fafc;
    --white: #ffffff;
    --success: #10b981;
    --radius: 16px;
    --shadow: 0 4px 24px rgba(15,23,42,0.08);
    --shadow-lg: 0 12px 48px rgba(15,23,42,0.14);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  /* ─── Page Shell ─── */
  .appt-page {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 2rem 1rem;
    background: url(https://domyinsurance.com/images/Insurance_Companybackground.png) no-repeat center center;
    background-size: cover;
        padding-bottom: 120px;
  }

  .appt-card {
    width: 100%;
    max-width: 860px;
    background: var(--white);
    border-radius: 24px;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    border: 1px solid var(--border);
    margin-top: 90px;
  }

  /* ─── Header ─── */
  .appt-header {
    padding: 2rem 2.5rem 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .appt-header-icon {
    width: 35px; height: 35px;
    background: var(--accent);
    border-radius: 12px;
    display: grid; place-items: center;
    color: white;
    font-size: 18px;
    flex-shrink: 0;
  }

  .appt-header h1 {
    font-size: 20px;
    font-weight: bold;
    color: var(--dark);
    line-height: 1.2;
    margin-top: 0px;
    margin-bottom: 0px;
  }

  .appt-header p {
    font-size: 0.85rem;
    color: var(--light);
    margin-top: 2px;
  }

  /* ─── Progress Steps ─── */
  .appt-progress {
    padding: 1.5rem 2.5rem;
    border-bottom: 1px solid var(--border);
    background: var(--bg);
  }

  .steps-track {
    display: flex;
    align-items: center;
    gap: 0;
    overflow-x: auto;
    scrollbar-width: none;
  }
  .steps-track::-webkit-scrollbar { display: none; }

  .step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex: 1;
    min-width: 80px;
    cursor: pointer;
    position: relative;
    transition: var(--transition);
        margin-top: 7px;
  }

  .step-item::before {
    content: '';
    position: absolute;
    top: 18px;
    left: calc(50% + 18px);
    width: calc(100% - 36px);
    height: 2px;
    background: var(--border);
    z-index: 0;
    transition: var(--transition);
  }
  .step-item:last-child::before { display: none; }
  .step-item.done::before, .step-item.active::before {
    background: var(--accent);
  }

  .step-bubble {
    width: 36px; height: 36px;
    border-radius: 50%;
    border: 2px solid var(--border);
    background: var(--white);
    display: grid; place-items: center;
    font-size: 13px;
    font-weight: 600;
    color: var(--light);
    z-index: 1;
    transition: var(--transition);
    position: relative;
  }

  .step-item.done .step-bubble {
    background: #278ddb;
    border-color: #278ddb;
    color: white;
  }
  .step-item.done .step-bubble::after {
    content: '\f00c';
    font-weight: 900;
    font-size: 12px;
    color: white;
    position: absolute;
  }
  .step-item.done .step-bubble span { display: none; }

  .step-item.active .step-bubble {
    background: #278ddb;
    border-color: #278ddb;
    color: #fff !important;
    box-shadow: 0 0 0 5px rgba(26,86,219,0.15);
  }

  .step-label {
    font-size: 14px;
    font-weight: 500;
    color: var(--dark);
    text-align: center;
    white-space: nowrap;
    transition: var(--transition);
  }
  .step-item.active .step-label { color: #278ddb; font-weight: 600; }
  .step-item.done .step-label { color: var(--mid); }

  /* ─── Panel Body ─── */
  .appt-body {
    padding: 2rem 2.5rem;
    min-height: 320px;
    position: relative;
  }

  .wizard-panel {
    display: none;
    animation: fadeSlide 0.35s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .wizard-panel.active { display: block; }

  @keyframes fadeSlide {
    from { opacity: 0; transform: translateX(18px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  .panel-title {
    font-size: 20px;
    font-weight: bold;
    color: var(--dark);
    margin-bottom: 0.35rem;
  }

  .panel-sub {
    font-size: 13px;
    color: #000;
    margin-bottom: 1.75rem;
  }

  /* ─── Client Type Cards ─── */
  .client-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }

  .client-card {
    border: 2px solid var(--border);
    border-radius: var(--radius);
    padding: 1.75rem 1.5rem;
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    background: var(--white);
    text-decoration: none;
    color: inherit;
    display: block;
  }

  .client-card:hover {
    border-color: var(--accent-mid);
    background: var(--accent-light);
    transform: translateY(-2px);
    box-shadow: var(--shadow);
  }

  .client-card.selected {
    border-color: var(--accent);
    background: var(--accent-light);
  }

  .client-card-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    background: var(--accent-light);
    display: grid; place-items: center;
    font-size: 22px;
    color: var(--accent);
    margin: 0 auto 1rem;
    transition: var(--transition);
  }
  .client-card:hover .client-card-icon,
  .client-card.selected .client-card-icon {
    background: var(--accent);
    color: white;
  }

  .client-card h3 {
    font-size: 2rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 1.4rem;
  }

  .client-card p {
    font-size: 14px;
    color: var(--dark);
    line-height: 2;
  }

  .form-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 0.5rem;
  }

  .form-select, .form-input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 15px;
    color: var(--dark);
    background: var(--white);
    transition: var(--transition);
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
  }

  .form-input {
    background-image: none;
  }

  .form-select:focus, .form-input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(26,86,219,0.1);
  }

  /* ─── Radio Meeting Types ─── */
  .meeting-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }

  .meeting-option {
    border: 2px solid var(--border);
    border-radius: var(--radius);
    padding: 1.25rem 1rem;
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    position: relative;
  }

  .meeting-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }

  .meeting-option:hover {
    border-color: var(--accent-mid);
    background: var(--accent-light);
  }

  .meeting-option.selected {
    border-color: var(--accent);
    background: var(--accent-light);
  }

  .meeting-option .m-icon {
    font-size: 35px;
    color: var(--light);
    margin-bottom: 0.5rem;
    transition: var(--transition);
  }
  .meeting-option:hover .m-icon,
  .meeting-option.selected .m-icon {
    color: var(--accent);
  }

  .meeting-option .m-label {
    font-size: 15px;
    font-weight: 600;
    color: var(--dark);
  }

  .meeting-option .check-dot {
    width: 20px; height: 20px;
    border-radius: 50%;
    border: 2px solid var(--border);
    background: white;
    position: absolute;
    top: 10px; right: 10px;
    display: grid; place-items: center;
    transition: var(--transition);
  }
  .meeting-option.selected .check-dot {
    background: var(--accent);
    border-color: var(--accent);
  }
  .meeting-option.selected .check-dot::after {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: white;
  }

  /* ─── Date + Time ─── */
  .date-time-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
  }

  .time-slots {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
    margin-top: 0.5rem;
  }

  .time-slot {
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: 15px;
    font-weight: 500;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    color: var(--mid);
    background: var(--white);
  }
  .time-slot:hover { border-color: var(--accent-mid); color: var(--accent); background: var(--accent-light); }
  .time-slot.selected { background: var(--accent); color: white; border-color: var(--accent); }

  /* ─── Contact Info ─── */
  .contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }
  .contact-grid .full-width { grid-column: 1 / -1; }

  /* ─── Footer / Buttons ─── */
  .appt-footer {
    padding: 1.25rem 2.5rem 1.75rem;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--bg);
  }

  .step-counter {
    font-size: 13px;
    color: var(--dark);
    font-weight: 500;
  }

  .btn-group { display: flex; gap: 0.75rem; align-items: center; }

  .btn {
    padding: 0.65rem 1.5rem;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .btn-primary {
    background: var(--accent);
    color: white;
  }
  .btn-primary:hover {
    background: #1748c4;
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(26,86,219,0.3);
  }

  .btn-secondary {
    background: var(--white);
    color: var(--mid);
    border: 1.5px solid var(--border);
  }
  .btn-secondary:hover { background: var(--bg); border-color: var(--mid); }

  .btn-success {
    background: var(--success);
    color: white;
  }
  .btn-success:hover { background: #0da870; transform: translateY(-1px); }

  /* ===========================
       NAVASO FOOTER STYLES
    =========================== */
  #site-footer {
      background: #2a5684;
      color: #fff;
      font-size: 0.88rem;
      padding-left: 0px;
      margin-left: 0px;
  }

  .footer-top {
      padding: 1px 5% 10px;
      border-bottom: 1px solid rgba(255,255,255,0.07);
  }

  .quick-links ul {
      padding: 0;
      margin: 0;
      list-style: none;
  }

  .quick-links-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
  }

  .footer-grid {
      gap: 48px;
      max-width: 1400px;
      margin: 0 auto;
  }

  .footer-col h4 {
      font-size: 23px;
      color: #fff;
      font-weight: bold;
      margin-bottom: 20px;
      position: relative;
      padding-bottom: 12px;
      border-bottom: 2px solid #337ab7;
      text-align: center;
  }

  .footer-col ul li {
      margin-bottom: 10px;
  }

  .footer-col ul li a {
      color: #fff;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: var(--transition);
      font-size: 15px;
      text-decoration: none;
  }

  .footer-col ul li a i {
      font-size: 0.7rem;
      color: var(--gold);
      transition: transform 0.25s;
  }

  .footer-col ul li a:hover {
      color: var(--navy-mid);
      padding-left: 4px;
      font-weight: bold;
  }

  /* Footer Bottom */
  .footer-bottom {
      padding: 10px 0px;
      background: #3498db;
  }

  .footer-bottom-inner {
      max-width: 1280px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
      padding: 0px 20px !important;
  }

  .footer-bottom p { font-size: 17px; color: #fff; margin: 0; }
  .footer-bottom p strong { color: #fff; }

  :root {
      --navy-mid: #337ab7;
  }

  /* ─── Responsive ─── */
  @media (max-width: 640px) {
    .appt-body { padding: 1.5rem 1.25rem; }
    .appt-header { padding: 1.5rem 1.25rem 1rem; }
    .appt-progress { padding: 1rem 1.25rem; }
    .appt-footer { padding: 1rem 1.25rem; }
    .client-cards { grid-template-columns: 1fr; }
    .meeting-grid { grid-template-columns: 1fr; }
    .date-time-grid { grid-template-columns: 1fr; }
    .contact-grid { grid-template-columns: 1fr; }
    .step-label { display: none; }
    .step-item { min-width: 40px; }
  }

  @media (max-width:1109px) {
      .quick-links-grid {
          display: grid;
          grid-template-columns: repeat(2, 1fr);
          gap: 20px;
      }
  }
  @media (max-width:600px) {
      .quick-links-grid {
          display: grid;
          grid-template-columns: repeat(1, 1fr);
          gap: 20px;
      }
      .footer-col ul li a {
          justify-content: center;
      }
      .footer-bottom-inner {
          flex-direction: column;
          align-items: center;
      }
      .footer-bottom p {
          font-size: 14px;
          text-align: center;
      }
  }

  .step-item.active .step-bubble span { color: white; }
  .step-item.done .step-bubble span {
      display: block;
      color: white;
  }

  /* ===========================
        FOOTER STYLES
    =========================== */
    :root {
        --primary-blue: #0d6efd;
        --transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #site-footer {
        background: #1e3a5f;
        color: #fff;
        font-size: 0.88rem;
        padding-left: 0px;
        margin-left: 0px;
        position: relative;
        margin-top: 0px;
    }
    
    .footer-wave-wrapper {
        position: absolute;
        top: -98px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    
    .footer-wave {
        display: block;
        width: calc(100% + 1.3px);
        height: 100px;
    }

    .footer-top {
        padding: 15px 5% 30px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    
    .footer-grid { 
        display: grid; 
        grid-template-columns: 300px 1fr; 
        gap: 60px; 
        max-width: 1400px; 
        margin: 0 auto; 
    }
    
    .footer-about p {
        color: rgba(255,255,255,0.7);
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 20px;
        margin-top: 15px;
    }
    
    .social-icons a {
        width: 32px;
        height: 32px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        margin-right: 8px;
        transition: 0.3s;
    }
    
    .social-icons a:hover {
        background: var(--primary-blue);
        border-color: var(--primary-blue);
    }

    .quick-links-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .quick-links ul { padding: 0; margin: 0; list-style: none; }
    
    .footer-col h4 {
        font-size: 16px; color: #fff; font-weight: bold; margin-bottom: 20px;
        padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left;
    }
    .footer-col ul li { margin-bottom: 12px; }
    .footer-col ul li a { color: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 8px; transition: var(--transition); font-size: 13px; text-decoration: none;}
    .footer-col ul li a i { font-size: 0.7rem; color: #fff; }
    .footer-col ul li a:hover { color: #fff; padding-left: 4px; }

    /* Footer Bottom */
    .footer-bottom { padding: 20px 0px; background: #1e3a5f; }
    .footer-bottom-inner { max-width: 1415px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 0px 20px; }
    .footer-bottom p { font-size: 13px; color: rgba(255,255,255,0.6); margin:0;}
    .footer-bottom-links a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 13px; margin: 0 5px; transition: 0.3s;}
    .footer-bottom-links a:hover { color: #fff; }

    .footer-col.footer-about {
         border-right: 2px solid #ffffff12 !important;
         padding-right: 32px !important;
    }

    .footer-col.quick-links {
        margin-top: auto;
        margin-bottom: auto;
        margin-left: auto;
        margin-right: auto;
    }

    @media (max-width: 1100px) { 
        .footer-grid { grid-template-columns: 1fr; gap: 40px; text-align: center; } 
        .footer-col h4 { text-align: center; }
        .footer-col ul li a { justify-content: center; }
        .social-icons { justify-content: center; display: flex; }
        .footer-col.footer-about { border-right: none !important; padding-right: 0 !important; }
    }
    @media (max-width: 768px) {
        .quick-links-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .quick-links-grid { grid-template-columns: 1fr; }
        .footer-top { padding: 40px 5%; }
        .footer-bottom-inner { flex-direction: column; text-align: center; justify-content: center;}
    }
    @media (max-width: 991px) {
        .footer-col.footer-about img {
            margin: auto;
        }
    }
    .btn:focus, .btn:active:focus, .btn.active:focus, .btn.focus, .btn:active.focus, .btn.active.focus{
      outline: none !important; 
    }
</style>

<div class="appt-page">
  <div class="appt-card">

    <!-- Header -->
    <div class="appt-header">
      <div class="appt-header-icon">
        <i class="fas fa-calendar-alt"></i>
      </div>
      <div>
        <h1>Book an Appointment</h1>
      </div>
    </div>

    <!-- Progress -->
    <div class="appt-progress">
      <div class="steps-track" id="stepsTrack">
        <div class="step-item active" data-step="1">
          <div class="step-bubble"><span>1</span></div>
          <div class="step-label">Client Type</div>
        </div>
        <div class="step-item" data-step="2">
          <div class="step-bubble"><span>2</span></div>
          <div class="step-label">Service</div>
        </div>
        <div class="step-item" data-step="3">
          <div class="step-bubble"><span>3</span></div>
          <div class="step-label">Meeting</div>
        </div>
        <div class="step-item" data-step="4">
          <div class="step-bubble"><span>4</span></div>
          <div class="step-label">Advisor</div>
        </div>
        <div class="step-item" data-step="5">
          <div class="step-bubble"><span>5</span></div>
          <div class="step-label">Date &amp; Time</div>
        </div>
        <div class="step-item" data-step="6">
          <div class="step-bubble"><span>6</span></div>
          <div class="step-label">Your Info</div>
        </div>
      </div>
    </div>

    <!-- Panel Body -->
    <div class="appt-body">

      <!-- Panel 1: Client Type -->
      <div class="wizard-panel active" id="panel-1">
        <h2 class="panel-title">Welcome! Are you a new or existing client?</h2>
        <p class="panel-sub">Choose how you'd like to proceed with your appointment.</p>
        <div class="client-cards">
          <div class="client-card" id="newClientCard" onclick="selectClientType('new')">
            <div class="client-card-icon"><i class="fas fa-user-plus"></i></div>
            <h3>New Client</h3>
            <p>First time visiting? Continue as a guest and we'll get you started.</p>
          </div>
          <a href="#" class="client-card">
            <div class="client-card-icon"><i class="fas fa-user-check"></i></div>
            <h3>Existing Client</h3>
            <p>Already have an account? Sign on for a faster booking experience.</p>
          </a>
        </div>
      </div>

      <!-- Panel 2: Service -->
      <div class="wizard-panel" id="panel-2">
        <h2 class="panel-title">What service do you need?</h2>
        <p class="panel-sub">Select the service you'd like to discuss with our team.</p>
        <div class="form-row">
          <label class="form-label" for="service">Service Type</label>
          <select id="service" name="service" class="form-select">
            <option value="">— Select a service —</option>
            <option value="16">Auto Insurance</option>
            <option value="17">Boat Insurance</option>
            <option value="18">Bond</option>
            <option value="19">Business General Liability Insurance</option>
            <option value="20">Home Insurance</option>
            <option value="21">Hotel / Motel Insurance</option>
            <option value="22">Investment Property</option>
            <option value="23">Professional Liability Insurance</option>
            <option value="24">Renters Insurance</option>
            <option value="25">Workmen's Compensation</option>
          </select>
          <input type="hidden" id="regarding_shortname" name="regarding_shortname" value="">
          <input type="hidden" name="client_type" value="new_client">
        </div>
      </div>

      <!-- Panel 3: Meeting Type -->
      <div class="wizard-panel" id="panel-3">
        <h2 class="panel-title">How would you like to meet?</h2>
        <p class="panel-sub">Choose the format that's most convenient for you.</p>
        <div class="meeting-grid">
          <div class="meeting-option" onclick="selectMeeting(this, 2)">
            <input type="radio" name="type_of_meeting" value="2">
            <div class="check-dot"></div>
            <div class="m-icon"><i class="fas fa-handshake"></i></div>
            <div class="m-label">In Person</div>
          </div>
          <div class="meeting-option" onclick="selectMeeting(this, 3)">
            <input type="radio" name="type_of_meeting" value="3">
            <div class="check-dot"></div>
            <div class="m-icon"><i class="fas fa-phone-alt"></i></div>
            <div class="m-label">Phone Call</div>
          </div>
          <div class="meeting-option" onclick="selectMeeting(this, 4)">
            <input type="radio" name="type_of_meeting" value="4">
            <div class="check-dot"></div>
            <div class="m-icon"><i class="fas fa-video"></i></div>
            <div class="m-label">Virtual Meeting</div>
          </div>
        </div>
      </div>

      <!-- Panel 4: Advisor -->
      <div class="wizard-panel" id="panel-4">
        <h2 class="panel-title">Who would you like to meet with?</h2>
        <p class="panel-sub">Choose your preferred advisor or let us assign one for you.</p>
        <div class="form-row">
          <label class="form-label" for="employee">Select Advisor</label>
          <select id="employee" name="employee" class="form-select">
            <option value="">— Any available advisor —</option>
          </select>
        </div>
      </div>

      <!-- Panel 5: Date & Time -->
      <div class="wizard-panel" id="panel-5">
        <h2 class="panel-title">Pick your date &amp; time</h2>
        <p class="panel-sub">Choose a slot that works best for your schedule.</p>
        <div class="date-time-grid">
          <div>
            <div class="form-row">
              <label class="form-label" for="date">Preferred Date</label>
              <input type="date" id="date" name="date" class="form-input" required autocomplete="off">
            </div>
            <div class="form-row" style="margin-top:20px;">
              <label class="form-label">Preferred Time (EST)</label>
              <div class="time-slots" id="timeSlots">
                <div class="time-slot" onclick="selectTime(this)">9:00 AM</div>
                <div class="time-slot" onclick="selectTime(this)">9:30 AM</div>
                <div class="time-slot" onclick="selectTime(this)">10:00 AM</div>
                <div class="time-slot" onclick="selectTime(this)">10:30 AM</div>
                <div class="time-slot" onclick="selectTime(this)">11:00 AM</div>
                <div class="time-slot" onclick="selectTime(this)">11:30 AM</div>
                <div class="time-slot" onclick="selectTime(this)">1:00 PM</div>
                <div class="time-slot" onclick="selectTime(this)">1:30 PM</div>
                <div class="time-slot" onclick="selectTime(this)">2:00 PM</div>
                <div class="time-slot" onclick="selectTime(this)">2:30 PM</div>
              </div>
              <input type="hidden" id="selected_time" name="preferred_time" value="">
            </div>
          </div>
        </div>
      </div>

      <!-- Panel 6: Contact Info -->
      <div class="wizard-panel" id="panel-6">
        <h2 class="panel-title">Your contact information</h2>
        <p class="panel-sub">We'll use this to confirm your appointment and send reminders.</p>
        <div class="contact-grid">
          <div class="form-row">
            <label class="form-label" for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" class="form-input" placeholder="John">
          </div>
          <div class="form-row">
            <label class="form-label" for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" class="form-input" placeholder="Doe">
          </div>
          <div class="form-row">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-input" placeholder="john@example.com">
          </div>
          <div class="form-row">
            <label class="form-label" for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="form-input" placeholder="(555) 000-0000">
          </div>
          <div class="form-row full-width">
            <label class="form-label" for="notes">Additional Notes <span style="font-weight:400;text-transform:none;">(optional)</span></label>
            <textarea id="notes" name="notes" class="form-input" rows="3" placeholder="Anything we should know before your appointment..." style="resize:vertical;min-height:80px"></textarea>
          </div>
        </div>
      </div>

    </div>

    <!-- Footer Buttons -->
    <div class="appt-footer">
      <span class="step-counter" id="stepCounter">Step 1 of 6</span>
      <div class="btn-group">
        <button class="btn btn-secondary" id="btnPrev" onclick="prevStep()" style="display:none ;   border-radius: 10px !important;">
          <i class="fas fa-arrow-left" style="font-size:12px"></i> Back
        </button>
        <button class="btn btn-primary" id="btnNext" onclick="nextStep()" style="background: #278ddb !important;    border-radius: 10px !important;">
          Continue <i class="fas fa-arrow-right" style="font-size:12px"></i>
        </button>
      </div>
    </div>

  </div>
</div>

<!-- ======= NEW FOOTER ======= -->
<footer id="site-footer">
    
    <!-- SVG Footer Wave Container -->
    <div class="footer-wave-wrapper">
        <svg class="footer-wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 30 C240 90 480 95 720 60 C960 25 1200 20 1440 45 V100 H0Z" fill="#57b8f2" opacity=".9"></path>
            <path d="M0 50 C240 100 480 105 720 72 C960 40 1200 35 1440 60 V100 H0Z" fill="#1e3a5f"></path>
        </svg>
    </div>

    <div class="footer-top">
        <div class="footer-grid">
            
            <!-- Company Intro & Logo -->
            <div class="footer-col footer-about">
                <img src="https://domyinsurance.com/images/Footer_Logo.svg" alt="Do My Insurance" style="max-width: 160px;">
                <p>Your trusted partner for reliable insurance solutions. We are committed to providing the protection and peace of mind you deserve.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col quick-links">
               <div class="quick-links-grid">
                <ul>
                    <h4>Quick Links</h4>
                    <li><a href="{{url('/')}}"><i class="fas fa-angle-right"></i>Home</a></li>
                    <li><a href="{{url('/contact')}}"><i class="fas fa-angle-right"></i>Contact Us</a></li>
                    <li><a href="{{url('/complaints')}}"><i class="fas fa-angle-right"></i>Complaint</a></li>
                </ul>
                <ul>
                    <h4>Members</h4>
                    <li><a href="{{route('customers.login') }}"><i class="fas fa-angle-right"></i>Member Login</a></li>
                    <li><a href="{{route('customers.memberinquiry') }}"><i class="fas fa-angle-right"></i>Member Inquiry</a></li>
                    <li><a href="{{ url('/customers/customerregister') }}"><i class="fas fa-angle-right"></i>Member Registration</a></li>
                </ul>
                <ul>
                    <h4>Agent / Agency</h4>
                    <li><a href="{{route('broker-agent.login') }}"><i class="fas fa-angle-right"></i>Agent / Agency Login</a></li>
                    <li><a href="{{route('broker-agent.inquiry') }}"><i class="fas fa-angle-right"></i>Agent / Agency Inquiry</a></li>
                    <li><a href="{{ url('broker-agent/registration') }}"><i class="fas fa-angle-right"></i>Agent / Agency Registration</a></li>
                </ul>
                <ul>
                    <h4>More Info</h4>
                    <li><a href="{{ url('/employee/login') }}"><i class="fas fa-angle-right"></i>Employee</a></li>
                    <li><a href="{{ url('/employment') }}"><i class="fas fa-angle-right"></i>Employment</a></li>
                    <li><a href="" data-toggle="modal" data-target="#product_modal"><i class="fas fa-angle-right"></i>Industries</a></li>
                </ul>
            </div>
            
            <!-- Modal -->
            <div class="modal fade" id="product_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
               <div class="modal-dialog" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Industries List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <div class="modal-body" style="height:430px; font-size: 14px;">
                         <ul id="ul" style="margin-left: 10px;">
                             <?php 
                             $industries_list=DB::table('industries_master')->orderBy('name', 'ASC')->get();
                             ?>
                             @foreach($industries_list as $cate)
                             <li class="col-sm-6" style="padding-right: 0px;">{{ucwords($cate->name)}}</li>
                             @endforeach
                         </ul>
                     </div>
                  </div>
               </div>
            </div>
            
        </div>
    </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="footer-bottom-inner">
            <p>&copy; 2026 <strong>DO MY INSURANCE</strong>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a> | <a href="#">Terms of Use</a> | <a href="#">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<script>
  let currentStep = 1;
  const totalSteps = 6;

  function goToStep(step) {
    document.querySelectorAll('.wizard-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-' + step).classList.add('active');

    document.querySelectorAll('.step-item').forEach((el, i) => {
      el.classList.remove('active', 'done');
      const n = i + 1;
      if (n < step) el.classList.add('done');
      else if (n === step) el.classList.add('active');
    });

    document.getElementById('stepCounter').textContent = 'Step ' + step + ' of ' + totalSteps;
    document.getElementById('btnPrev').style.display = step > 1 ? 'inline-flex' : 'none';

    const btnNext = document.getElementById('btnNext');
    if (step === totalSteps) {
      btnNext.innerHTML = '<i class="fas fa-check" style="font-size:12px"></i> Confirm Booking';
      btnNext.className = 'btn btn-success';
    } else {
      btnNext.innerHTML = 'Continue <i class="fas fa-arrow-right" style="font-size:12px"></i>';
      btnNext.className = 'btn btn-primary';
    }

    currentStep = step;
  }

  function nextStep() {
    if (currentStep === 1) {
      const newCard = document.getElementById('newClientCard');
      if (!newCard.classList.contains('selected')) {
        newCard.classList.add('selected');
      }
    }
    if (currentStep < totalSteps) {
      goToStep(currentStep + 1);
    } else {
      submitForm();
    }
  }

  function prevStep() {
    if (currentStep > 1) goToStep(currentStep - 1);
  }

  function selectClientType(type) {
    document.getElementById('newClientCard').classList.toggle('selected', type === 'new');
  }

  function selectMeeting(el, value) {
    document.querySelectorAll('.meeting-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type="radio"]').checked = true;
  }

  function selectTime(el) {
    document.querySelectorAll('.time-slot').forEach(t => t.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('selected_time').value = el.textContent.trim();
  }

  function submitForm() {
    alert('Appointment request submitted! We will confirm your booking shortly.');
  }

  const today = new Date().toISOString().split('T')[0];
  document.getElementById('date').min = today;

  document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function (e) {
        let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        e.target.value = !x[2] 
            ? x[1] 
            : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
});
</script>

@endsection