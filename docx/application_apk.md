# Mobile Application Architecture & Strategy (APK)

## Executive Summary
This document outlines the architecture and strategy for extending the ARIBA SOC Admin platform into a mobile application. Bringing SOC capabilities to mobile enables analysts to respond to threats while on the move, ensuring 24/7 coverage.

The core requested modules are:
1.  **Alarm System** (Real-time Critical Alerts)
2.  **Messages** (Team Communication & Collaboration)
3.  **Ticket Board** (Incident Management)

---

## 1. Technical Architecture Options

We recommend two possible approaches depending on budget and timeline.

### Option A: Cross-Platform Native App (Recommended)
**Technology:** Flutter (Dart) or React Native (JS/TS).
**Why:** Best performance, native push notifications, background services for alarms, and smooth "app-like" feel.
**Pros:** Single codebase for Android (APK) and iOS (IPA).
**Cons:** Higher development effort than PWA.

### Option B: Progressive Web App (PWA) + TWA
**Technology:** Existing Laravel Blade + Vue/Alpine (Enhanced) wrapped in Trusted Web Activity (TWA).
**Why:** Extremely fast to deploy (just a wrapper around existing site).
**Pros:** Zero new code logic, just responsive design improvements.
**Cons:** Poor background push notification reliability on iOS (improved on Android), less "native" feel.

**Decision:** For a mission-critical SOC Alarm system, **Option A (Flutter)** is highly recommended due to the need for **reliable, loud, background push notifications** which PWAs struggle with on some devices.

---

## 2. API & Backend Requirements

The Laravel backend is already well-positioned but needs specific mobile-first endpoints.

### Authentication
*   **Method:** Laravel Sanctum (Token-based).
*   **Security:** Biometric Login (Fingerprint/FaceID) wrapper on mobile device.

### Real-Time Layer
*   **Tech:** Laravel Reverb (WebSockets).
*   **Client:** `laravel-echo` (JS) or `pusher_client` (Flutter/Dart).
*   **Function:** Instant delivery of Chat messages and Alarm triggers without polling.

### Push Notifications (Critical)
*   **Service:** Firebase Cloud Messaging (FCM).
*   **Flow:**
    1.  Laravel fires `AlarmTriggered` event.
    2.  Notification Channel sends payload to FCM.
    3.  FCM wakes up the Android phone, plays a loud siren sound (even if app is closed).

---

## 3. Module Breakdown

### 🚨 Module 1: Alarm System (Priority Critical)
**Goal:** Wake up the analyst when a Critical High Severity Alert occurs.

**Features:**
*   **Override Silent Mode:** App permission to play loud sound even if phone is on Do Not Disturb (Critical Alerts entitlement).
*   **One-Tap Acknowledge:** Big red button to "Acknowledge" (stops sound for team) or "Escalate".
*   **Live Stream:** View live logs/Wazuh data regarding the specific alert immediately.

### 💬 Module 2: Team Messages (Collaboration)
**Goal:** Secure, encrypted comms for the SOC team.

**Features:**
*   **War Rooms:** Dedicated channels for specific Tickets (linked via ID).
*   **Typing Indicators:** See who is responding.
*   **File Sharing:** Upload screenshots of threats directly from phone gallery.
*   **Voice Notes:** Quick voice commands for complex incident descriptions.

### 🎫 Module 3: Ticket Board (Kanban/List)
**Goal:** Triage and update status on the go.

**Features:**
*   **Kanban View:** Swipe tickets between "New" -> "Investigation" -> "Resolved".
*   **Quick Actions:** Swipe left to "Close", Swipe right to "Assign to Me".
*   **SLA Countdown:** Visual timer on ticket cards showing time remaining before breach.

---

## 4. Proposed Project Structure (Flutter Example)

```
/lib
  /core
    /auth          (Sanctum logic)
    /push          (FCM logic)
    /socket        (Reverb logic)
  /modules
    /dashboard     (Overview stats)
    /alerts        (The Alarm System view)
    /chat          (Team Messages)
    /tickets       (Kanban Board)
  /widgets         (Reusable UI components)
  main.dart
```

## 5. Next Steps for Development

1.  **API Preparation:**
    *   Ensure all `TicketController` and `ChatController` methods return JSON when `Accept: application/json` is utilized.
    *   Create a new route file `routes/api_v2.php` dedicated to mobile-optimized, lightweight responses.

2.  **FCM Setup:**
    *   Register project on Firebase Console.
    *   Install `laravel-notification-channels/fcm`.

3.  **Prototype:**
    *   Build a simple Flutter app with just Login + Alarm Receive functionality to test the critical path.

## 6. Project Idea: "SOC Pocket Command"

**Concept:** A simplified app that resembles a futuristic pager/commander interface.
**Design:** Dark mode only (OLED Black), Neon accents (Red/Cyan), big tactical buttons.
**UX:** Minimal typing. Mostly tap-to-acknowledge, tap-to-assign, voice-to-text for notes.

> **Conclusion:** Building an APK is definitely possible and recommended for the Alarm functionality. Start with the API layer in Laravel first.
