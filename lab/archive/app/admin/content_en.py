"""English content pack for the CAIRN Records Terminal. Selected at Docker
build time (see Dockerfile ARG LANG) - admin_panel.py never branches on
language."""

RECORDS = [
    (101, "ONI Section III - Disposition Order 2547-014",
     "//CLASSIFIED - ONI SECTION III - EYES ONLY//\n"
     "DISPOSITION ORDER 2547-014\n"
     "FROM: Cmdr. I. Petrov, ONI Section III\n"
     "TO: CAIRN Records Custodian\n"
     "DATE: 2547-02-11\n"
     "RE: SPINDLE decommission - records disposition\n\n"
     "Per review of the SPINDLE decommission, all case material predating the\n"
     "2547 migration is reclassified RESTRICTED - DISPOSITION HOLD pending further\n"
     "review. Active dependent cases remain on LEDGER. All acquisition-era\n"
     "material, including subject transfer records and program correspondence,\n"
     "is to be retained on this node pending full transfer to permanent\n"
     "archival custody, and is not to be referenced in any active OCPA case\n"
     "file in the interim.\n\n"
     "Note for custodian: this is a staging mirror, not the permanent archive.\n"
     "Full decommission of this node was scheduled following transfer\n"
     "completion. Do not treat this system as production infrastructure.\n\n"
     "This order does not authorize destruction of the material. Retention only."),

    (102, "Substitution Protocol - Medical Annex",
     "//CLASSIFIED - ONI SECTION III - EYES ONLY//\n"
     "MEDICAL ANNEX - SUBSTITUTION PROTOCOL\n"
     "REVIEWED BY: Dr. M. Castel, ONI Section III Medical Oversight\n"
     "RE: Candidate acquisition - case closure procedure\n"
     "\n"
     "  1  Issue            one construct per acquisition\n"
     "  2  Specification    full-body, accelerated growth\n"
     "  3  Memory           retained from source sample\n"
     "  4  Motor skill      not retained, poor control of the hands\n"
     "  5  Appearance       acquired scars not reproduced\n"
     "  6  Duration         limited, not extendable\n"
     "  7  Program staff    not to attend, not to treat\n"
     "  8  Local physician  not on distribution\n"
     "  9  Subject informed not applicable\n"
     "\n"
     "AFTER LOCAL CLOSURE, ONI FILE REVIEW CONFIRMS:\n"
     "  1. certificate issued through the ordinary local channel\n"
     "  2. no post-mortem requested\n"
     "  3. no open inquiry, family or colonial administration\n"
     "\n"
     "(added later, different hand)\n"
     "I signed off on three of these. I asked to see the specification after\n"
     "the third one, not before the first. Nobody stopped me from asking.\n"
     "\n"
     "In February a night book from Skopje was passed to me, asking who had\n"
     "been in bed 3. I did not write back.\n"
     "- M.C."),

    (103, "Correspondence Fragment - C. Halsey to Section III, 2517",
     "//CLASSIFIED - ONI SECTION III - EYES ONLY//\n"
     "CORRESPONDENCE FRAGMENT (RECOVERED, PARTIAL)\n"
     "FROM: Dr. C. Halsey\n"
     "TO: ONI Section III\n"
     "DATE: 2517 (exact date not recovered)\n"
     "\n"
     "...you asked me whether I could live with it. I would like to start with\n"
     "the part you did not ask about.\n"
     "\n"
     "The specification says they cannot be extended. They will wake up. Someone\n"
     "will call them to dinner and pull a blanket over them. They will remember\n"
     "that person. I asked whether they know what they are. Nobody could tell\n"
     "me, so we agreed to stop asking.\n"
     "\n"
     "I will not pretend this is anything other than what it is. I am asking you\n"
     "to let me take seventy-five children without their consent or their\n"
     "parents'. I am also asking you to make seventy-five more and send those\n"
     "home. The paperwork carries only the first number.\n"
     "\n"
     "I believe it is necessary. Put the second number in as well.\n"
     "\n"
     "Proceed with the candidate list as submitted."),

    (104, "Internal Memo - CPO M. Kade to Records, 2540",
     "//CLASSIFIED - ONI SECTION III - EYES ONLY//\n"
     "INTERNAL MEMO\n"
     "FROM: CPO M. Kade, UNSC Training Command (Reach)\n"
     "TO: Records\n"
     "DATE: 2540\n"
     "\n"
     "Please add this to the training file of 07-B.\n"
     "\n"
     "I was one of Chief Mendez's training staff on Reach. I had a small group\n"
     "off the SPINDLE list, from the first day to the day of the augmentation.\n"
     "This is about one of them, because nobody ever asked me about him.\n"
     "\n"
     "07-B. Skopje kid, angriest six-year-old I ever met, best reflexes in the\n"
     "whole cohort by the second year. He had a long scar on his left forearm.\n"
     "If anyone asked, he said he had fought a door and won.\n"
     "\n"
     "After lights out he counted. Every night, up to fourteen. The first year I\n"
     "asked him what he was counting and he said bottle caps. The fifth year I\n"
     "asked again. He said he did not remember. He only knew it had to be\n"
     "fourteen.\n"
     "\n"
     "The official log on that one reads as a medical discharge. I was in the\n"
     "bay. I heard them call the time. I did not write that log.\n"
     "\n"
     "Somebody should be able to ask about him.\n"
     "\n"
     "- M. Kade, CPO"),

    (105, "Medical Certification Log Fragment - Case Closures 2517",
     "//CLASSIFIED - ONI SECTION III - EYES ONLY//\n"
     "MEDICAL CERTIFICATION LOG (FRAGMENT)\n"
     "RE: Death certificates issued under substitution protocol, 2517 batch\n\n"
     "  CASE REF        LOCAL CERTIFYING PHYSICIAN      ONI FILE REVIEW\n"
     "  OCPA-R4-11902    Dr. H. Idowu (Eridanus II)       M. Castel\n"
     "  OCPA-R4-11944    Dr. A. Petrides (Madrigal)       M. Castel\n"
     "  OCPA-R4-11887    Dr. T. Marlow (Skopje)           M. Castel\n"
     "  OCPA-R4-10733    Dr. H. Idowu (Eridanus II)       R. Achebe\n\n"
     "Batch tally by colony: Eridanus II 9, Madrigal 6, Skopje 1,\n"
     "all others 59. Total 75.\n\n"
     "Log fragment only - remaining entries lost in the SPINDLE migration."),

    (106, "Cryogenic Recovery Transfer Authorization - Subject 07-B",
     "//CLASSIFIED - ONI SECTION III - EYES ONLY//\n"
     "TRANSFER AUTHORIZATION (MEDICAL)\n"
     "RE: Post-augmentation recovery transfer, subject 07-B\n"
     "DATE: 2525 (augmentation cycle)\n\n"
     "Subject 07-B authorized for transfer to long-term cryogenic recovery\n"
     "pending reassessment. Augmentation bay report on file lists subject as\n"
     "clinically non-viable at time of transfer; recovery team elected to\n"
     "proceed with suspension rather than log a field determination.\n\n"
     "This authorization does not supersede or amend any existing case\n"
     "closure. It is filed separately per standing medical procedure for\n"
     "suspension-pending cases.\n\n"
     "No follow-up reassessment record has been located in this archive.\n\n"
     "[loan slip] Augmentation bay report, 07-B. Last signed out by\n"
     "Dr. R. Achebe, 2531-04-11. Returned the same day.\n\n"
     "[slip attached, 2547-03-04, Vault Custodian]\n"
     "Telemetry from the 07-B suspension unit now goes into the nightly\n"
     "CAIRN backup. The restore key is on the confidential share. By custody\n"
     "rule its passphrase is written down in this file only:\n\n"
     "  VLT-7730-quarry-ember-52"),

    (107, "Reel Inventory - Cabinet 4",
     "//ONI SECTION III - ADMINISTRATIVE//\n"
     "REEL INVENTORY - CABINET 4\n"
     "FROM: Vault Custodian, day shift\n"
     "TO: File\n"
     "DATE: 2547-03-02\n"
     "RE: Quarterly count\n"
     "\n"
     "  REEL   LABEL                                   FRAMES   CONDITION\n"
     "  4-01   Floor plans, sublevel 2                 212      good\n"
     "  4-02   Floor plans, sublevel 2 (duplicate)     212      good\n"
     "  4-03   Furniture contracts, 2531-2538          640      vinegar smell\n"
     "  4-04   Telephone directory, 2529               88       good\n"
     "  4-05   Telephone directory, 2530               91       good\n"
     "  4-06   (empty box)                             -        good\n"
     "  4-07   Cafeteria contracts, 2533               310      water stain\n"
     "\n"
     "Count agrees with last quarter. Reel 4-03 to be recopied, no date set."),

    (108, "Vault Climate Log - Week 11",
     "//ONI SECTION III - ADMINISTRATIVE//\n"
     "VAULT CLIMATE LOG - WEEK 11\n"
     "DATE: 2547-03-16\n"
     "RE: Temperature and relative humidity, 0600 and 1800 readings\n"
     "\n"
     "  DAY    0600           1800\n"
     "  Mon    18.1 C  34%    18.2 C  34%\n"
     "  Tue    18.1 C  34%    18.1 C  35%\n"
     "  Wed    18.0 C  34%    21.7 C  41%\n"
     "  Thu    19.2 C  37%    18.3 C  35%\n"
     "  Fri    18.1 C  34%    18.2 C  34%\n"
     "\n"
     "Wednesday evening: door held open during the lamp delivery, 1720 to 1810.\n"
     "Readings back within limits on Thursday evening. No further action."),

    (109, "Custodian Handover Checklist",
     "//ONI SECTION III - ADMINISTRATIVE//\n"
     "CUSTODIAN HANDOVER CHECKLIST\n"
     "FROM: Vault Custodian, day shift\n"
     "TO: Vault Custodian, night shift\n"
     "DATE: 2548-01-06\n"
     "\n"
     "  [x] Cabinets 1 to 9 locked, keys counted (9)\n"
     "  [x] Climate alarm tested\n"
     "  [x] Reader 1 and Reader 2 lamps off\n"
     "  [ ] Reader 3 lamp off (switch is stuck, unplug it)\n"
     "  [x] Anteroom kettle off\n"
     "  [x] Log signed\n"
     "\n"
     "Remarks: light above cabinet 6 hums. Reported to Facilities 2547-12-11."),

    (110, "Reader 3 Lamp - Replacement Request",
     "//ONI SECTION III - ADMINISTRATIVE//\n"
     "REQUISITION - READER 3 LAMP\n"
     "FROM: Vault Custodian, night shift\n"
     "TO: Section III Supply\n"
     "DATE: 2549-05-19\n"
     "RE: Replacement lamp, microfilm reader, third request\n"
     "\n"
     "The lamp in Reader 3 flickers. The first request was returned because\n"
     "the reader is listed as decommissioned. The second was returned because\n"
     "decommissioned equipment does not have lamps.\n"
     "\n"
     "Reader 3 is on. It cannot be switched off. Please send a lamp.\n"
     "\n"
     "SUPPLY: Returned. Node is scheduled for decommission, no new parts."),

    (111, "Vault Anteroom Visitor Log, 2547 Q1",
     "//ONI SECTION III - ADMINISTRATIVE//\n"
     "VAULT ANTEROOM - VISITOR LOG\n"
     "DATE: 2547 Q1\n"
     "\n"
     "  01-14   Fire inspector            passed, one extinguisher expired\n"
     "  01-21   Extinguisher delivery     wrong size\n"
     "  02-03   Extinguisher delivery     right size\n"
     "  02-11   Courier                   four envelopes in, from Region 4\n"
     "  02-19   Courier                   one envelope out, to Region 4\n"
     "  02-19   Elevator engineer         annual service, no faults\n"
     "  03-12   Lamp delivery             see climate log\n"
     "  03-28   Fire inspector            second visit, passed\n"
     "\n"
     "No visitor passed the inner door this quarter."),

    (112, "Augmentation - Procedures, Issue and Returns, 2525",
     "//CLASSIFIED - ONI SECTION III - EYES ONLY//\n"
     "AUGMENTATION - PROCEDURES, ISSUE AND RETURNS\n"
     "FROM: Augmentation Medical Group\n"
     "TO: Section III Supply\n"
     "DATE: 2525-04-30\n"
     "RE: SPINDLE cohort, 75 subjects, approx. age 14\n"
     "\n"
     "--- PAGE 1 OF 4: PURPOSE ---\n"
     "\n"
     "To bring subjects to the threshold for use of the armor. All procedures\n"
     "to be completed before subjects stop growing.\n"
     "Acceptable loss: 40% of subjects. Approved.\n"
     "\n"
     "  (pencil) Can we use another word than \"loss\"? - R.A.\n"
     "  (typed)  Wording stands.\n"
     "\n"
     "--- PAGE 2 OF 4: PROCEDURES ---\n"
     "\n"
     "  PROCEDURE                          EFFECT           KNOWN RISK\n"
     "  1  Carbide ceramic ossification    bone strength    bones pulverized, 3.8%\n"
     "  2  Muscular enhancement inj.       strength         fatal heart growth, 5%\n"
     "  3  Catalytic thyroid implant       growth           elephantiasis, 2%\n"
     "  4  Occipital capillary reversal    eyesight         lasting blindness, 11%\n"
     "  5  Superconducting fibrification   reflexes x3      Parkinson's, 12%\n"
     "     of neural dendrites\n"
     "\n"
     "Risks are stated one at a time. Combined risk of all five on the same\n"
     "subject: not calculated.\n"
     "Subjects may feel pain under anesthesia. This does not affect procedure.\n"
     "\n"
     "  (pencil) Calculate it. - R.A.\n"
     "  (typed)  Schedule does not allow.\n"
     "\n"
     "--- PAGE 3 OF 4: ISSUE AND RETURNS ---\n"
     "\n"
     "  ITEM                          ISSUED    USED    RETURNED\n"
     "  Ceramic graft, set                75      75           0\n"
     "  Catalytic implant, each           80      75           5\n"
     "  Identity band, each               75      75           0\n"
     "  Discharge uniform, set            75      33          42\n"
     "  Rehabilitation bed, each          20      11           9\n"
     "  Suspension unit, each             40      31           9\n"
     "\n"
     "--- PAGE 4 OF 4: RESULTS ---\n"
     "\n"
     "  Active        33    issued a discharge uniform, returned to unit\n"
     "  Discharged    12    one rehabilitation bed each, to Rehabilitation\n"
     "  Deceased      30    one suspension unit each, to Medical\n"
     "  Total         75\n"
     "\n"
     "  RECEIVED BY\n"
     "  Rehabilitation    beds, 11 used, 11 signed for\n"
     "  Medical           suspension units, 31 used, 30 signed for\n"
     "\n"
     "  (pencil) Please count again. - R.A.\n"
     "  (typed)  Total is correct. Closed."),
]

# Records released only against the subject's originating case number.
SEALED = {106: "OCPA-R4-11887"}

UI = {
    "lang": "en",
    "login_title": "CAIRN Records Terminal",
    "owner": "Office of Naval Intelligence, Section III",
    "classbar": "CLASSIFIED // ONI SECTION III // EYES ONLY",
    "login_warning": "Disposition hold access only. Unauthorized access is a violation of UNSC Military Code Art.\u00a012.",
    "placeholder_user": "Username",
    "placeholder_pass": "Password",
    "access_button": "Log in",
    "access_denied": "Access denied.",
    "dashboard_h1": "Disposition hold: record index",
    "crumbs": "Breadcrumb",
    "crumb_index": "Disposition hold",
    "column_id": "No.",
    "column_title": "Record",
    "column_date": "Date",
    "records": "Records in this hold",
    "terminal_status": "Terminal status",
    "status_hostname": "Hostname:",
    "status_user": "User:",
    "status_role": "Role:",
    "status_role_value": "staging mirror (post-SPINDLE migration, transfer pending)",
    "status_decommission": "Decommission:",
    "status_decommission_value": "scheduled, not completed",
    "record_not_found": "Record not found or out of scope.",
    "photo_on_file": "personnel photo on file",
    "sign_out": "Log out",
    "filter": "Find in index",
    "no_match": "No records match.",
    "uptime": "Session open:",
    "climate": "Vault climate",
    "temperature": "Temperature",
    "humidity": "Relative humidity",
    "climate_note": "Last three minutes",
    "access_log": "Access log",
    "log_time": "Time",
    "log_user": "User",
    "log_source": "Source",
    "log_action": "Action",
    "log_item": "Item",
    "access_note": "Last 12 entries, times in UTC. Full log: /var/log/cairn/access.log",
    "reader": "Microfilm reader",
    "frame": "Frame",
    "positive": "Positive",
    "negative": "Negative",
    "zoom_in": "Zoom in",
    "zoom_out": "Zoom out",
    "focus": "Focus",
    "lamp": "Lamp",
    "grain_off": "Hide film grain",
    "grain_on": "Show film grain",
    "prev": "Previous record",
    "next": "Next record",
    "close": "Close",
    "sealed": "Sealed",
    "sealed_heading": "Sealed individual custody record",
    "sealed_rule": "Release requires the subject's originating case number. A designation is not accepted.",
    "case_number": "Originating case number (OCPA-R4-)",
    "release_button": "Request release",
    "release_format": "Not a case number. Enter it as OCPA-R4- and five digits.",
    "release_denied": "Case number does not match the subject. The request has been logged. Another mismatch suspends releases.",
    "release_held": "Releases are suspended after repeated mismatches, until {} UTC.",
}
