# Bharat SkillNova Development Mission — DPDP Act Compliance Plan (Target: May 2027)

**Prepared for:** Management Review & Advance Approval  
**Regulatory Framework:** Digital Personal Data Protection (DPDP) Act, 2023 & DPDP Rules  
**Target Compliance Deadline:** **May 2027**  
**Scope:** Public Website (`bharatskillnova.com`), Central ERP (`portal.bharatskillnova.com`), Student Portal (`student.bharatskillnova.com`), Mock Test Portal (`mocktest.bharatskillnova.com`), and Public Verification (`verify.bharatskillnova.com`)

---

## 1. Executive Summary
Management has set **May 2027** as the target compliance milestone for full alignment with the **Digital Personal Data Protection (DPDP) Act**. This advance plan outlines the required technical, operational, and policy updates across five core pillars—**Privacy, Consent, Data Collection, Storage & Retention, and User Rights**—so Management can review, approve policy wording, and allocate phased rollouts ahead of the May 2027 deadline.

---

## 2. Five-Pillar Compliance Architecture

### Pillar 1: Privacy & Transparency Notices
- **Itemized Privacy Notice:** Present clear, plain-language notices at every data collection point (Student Admission, Franchise Application, Enquiry, Mock Test Registration, and Grievance/Deletion forms) specifying *what* data is collected and *why*.
- **Public Centre Display Minimization:** Already implemented on public Centre Locator and Centre Landing pages—only Registration Number, Centre Name, Short Location, and Last Updated timestamp are shown publicly; personal mobile numbers and email addresses are hidden.
- **Public Verification Masking:** `verify.bharatskillnova.com` displays only minimum required credential status (Certificate/Marksheet/ID validity, issuer, course, issue/revocation status) without exposing personal phone, email, or home address.

### Pillar 2: Explicit Consent & Withdrawal
- **Affirmative Opt-In Consent:** Add explicit, unchecked-by-default DPDP consent checkboxes on all public and admission forms (starting now on Grievance Redressal & Data Deletion forms, extending to Student Admission, Franchise Application, and Enquiry forms).
- **Consent Artifact Logging:** Store timestamp, IP/session reference, notice version, and purpose alongside each consent action in an immutable consent log.
- **One-Click Consent Withdrawal:** Provide a self-service Consent Manager in the Student Portal and public Data Rights page allowing users to withdraw optional consent (e.g., promotional announcements, SMS/WhatsApp alerts) with parity to giving consent.
- **Verifiable Guardian Consent (Minors < 18 Years):** Enforce guardian/parental verification fields and consent declaration during admission for minor students; prohibit behavioural tracking or targeted advertising for minors.

### Pillar 3: Data Collection & Minimization
- **Purpose-Bound Fields:** Audit all admission, franchise, and faculty forms to remove non-essential personal fields and mark optional fields clearly.
- **Guest Mock Test Isolation:** Guest users on `mocktest.bharatskillnova.com` can attempt free mock tests and daily quizzes without mandatory registration, OTP, or permanent PII storage.
- **Academy-Wise Data Isolation:** Enforce strict tenant scoping so Academy A cannot view, export, or download Student/Fee/Material records belonging to Academy B.

### Pillar 4: Storage, Security & Retention Schedule
- **Encryption & Access Control:** Enforce TLS in transit, bcrypt/Argon2 password hashing, role-based access control (7 authenticated panels), and signed/authorized file serving for private documents (ID cards, receipts, study materials, KYC uploads).
- **Data Localization & Backups:** Host production databases and encrypted backups in India-region data centres; run periodic isolated restore drills.
- **Defined Retention & Auto-Purge Schedule (To Be Approved by Management):**
  - *Unconverted Enquiries / Guest Sessions:* Auto-purge after **12 months** of inactivity.
  - *Inactive Student Accounts (non-certified):* Archive/anonymize after **3 years** post-course completion, subject to no pending dues.
  - *Fee Invoices, Financial Ledgers & Tax Records:* Retain for **8 years** per statutory accounting laws.
  - *Issued Certificates, Marksheets & QR Verification Logs:* Retain **permanently / institutional lifecycle** for employer/academic verification integrity (only minimal verification fields retained if a user requests erasure of ancillary profile data).
- **72-Hour Breach Notification Readiness:** Maintain an incident response playbook and forensic audit trail (`audit_logs`) to notify the Data Protection Board of India and affected Data Principals within statutory timelines.

### Pillar 5: User Rights (Data Principal Rights)
- **Right to Access Information:** Allow logged-in students, faculty, and franchise owners to view a summary of their stored personal data and active consents.
- **Right to Correction & Updating:** Self-service profile update requests + formal Correction Request workflow (`/data-deletion-request`).
- **Right to Erasure:** Automated eligibility check (verifying no active fee dues or mandatory statutory/certificate holds) and tracked erasure workflow.
- **Right to Grievance Redressal:** Dedicated `/grievance-redressal` portal with **48-hour acknowledgement** and **15-working-day resolution SLA** (upgrading to statutory Data Protection Board escalation tracking).
- **Right to Nominate:** Allow students/franchisees to nominate an authorized representative to exercise rights in case of incapacity.

---

## 3. Phased Implementation Roadmap (Now → May 2027)

| Phase | Target Window | Key Deliverables | Status |
| :--- | :--- | :--- | :--- |
| **Phase 1: Foundation & Policy Visibility** | **Q1–Q2 2026 (Current)** | • Publish May 2027 DPDP Roadmap on `/data-protection-policy`<br>• Enforce explicit `dpdp_consent` checkbox + timestamp logging on DPDP Grievance & Data Deletion forms<br>• Enforce Centre Details short-display privacy rule & verification masking | **Implemented** |
| **Phase 2: Consent Ledger & Form Rollout** | **Q3–Q4 2026** | • Dedicated `consent_records` table tracking notice version, timestamp, and withdrawal<br>• Add DPDP consent & minor/guardian declaration to Student Admission, Registration, Enquiry & Franchise forms<br>• Self-service Consent Withdrawal & Data Summary view in Student/Portal dashboards | **Planned (Awaiting Management Sign-off)** |
| **Phase 3: Retention Automation & Breach Readiness** | **Q1 2027** | • Automated scheduled purge/anonymization jobs for expired enquiries & guest attempts<br>• Data export ("Download My Data") & automated erasure workflow<br>• Breach notification drill & India-region backup/restore audit | **Planned** |
| **Phase 4: Final Audit & Go-Live** | **April – May 2027** | • Management & Legal Counsel final sign-off on all policy texts<br>• Full DPDP compliance penetration & privacy audit<br>• **May 2027 Full Enforcement Go-Live** | **Target Deadline: May 2027** |

---

## 4. Items Requiring Management Confirmation
1. **Data Protection Officer (DPO) / Grievance Officer:** Confirm official name, designation, dedicated email (`dpo@bharatskillnova.com` or `support@bharatskillnova.com`), and escalation phone number.
2. **Retention Periods:** Approve the proposed retention durations (12 months for unconverted enquiries, 3 years for inactive non-certified profiles, 8 years for financial ledgers, permanent for QR certificate verification).
3. **Minor Age Threshold & Guardian Verification:** Confirm OTP/document verification method for students under 18 years of age.
4. **Legal Wording Sign-Off:** Review and approve final Hindi/English privacy notice wording before Phase 2 rollout.
