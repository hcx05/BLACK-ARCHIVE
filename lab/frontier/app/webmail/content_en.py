"""English content pack for ROSTER webmail. Selected at Docker build time
(see Dockerfile ARG LANG) - webmail.py never branches on language."""

EMAILS = [
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-20 08:02", "unread": True,
     "subject": "Loading dock camera: image requested by vendor",
     "body": ("All,\n"
              "\n"
              "The vendor has asked for the last image recorded by camera 09 before the fault on\n"
              "Tuesday at 0540. It is attached.\n"
              "\n"
              "No action is required from staff. Drivers continue to use the intercom at the dock\n"
              "door. Progress is recorded in SUP-3318.\n"
              "\n"
              "--\n"
              "Facilities, Region 4\n"
              "Building 2, ground floor, ext. 4400, 0600-1800\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network."),
     "files": [{"name": "cam09_0540.webp", "url": "/ui/cam09_0540.webp", "size": "60 KB"}]},
    {"from": "cafeteria@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-20 07:41", "unread": True,
     "subject": "Cafeteria: closing at 1100 today",
     "body": ("Good morning,\n"
              "\n"
              "A reminder that the cafeteria closes at 1100 today for the scheduled deep clean.\n"
              "\n"
              "  Until 1100   Soup of the day, cold sandwiches, coffee\n"
              "  From 1100    Closed\n"
              "  Friday       Open from 0630 as usual\n"
              "\n"
              "The vending machines on the 2nd and 4th floors were refilled this morning.\n"
              "\n"
              "--\n"
              "Cafeteria, Building 2\n"
              "ext. 4450\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-19 16:25", "unread": True,
     "subject": "Visitor lanyards: please return blue ones",
     "body": ("All,\n"
              "\n"
              "Blue visitor lanyards have not been valid since 1 March. Of 40 issued, 29 are still\n"
              "outstanding.\n"
              "\n"
              "If you hosted a visitor in February, please check with them and hand in any blue\n"
              "lanyards at either front desk by 31 March.\n"
              "\n"
              "--\n"
              "Security desk, Region 4\n"
              "Building 2, front lobby, ext. 4500 (24 h)\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "mailroom@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-19 11:08", "unread": True,
     "subject": "Parcel without recipient",
     "body": ("A parcel arrived this morning addressed only to \"the tall one in Records\".\n"
              "\n"
              "  Size      30 x 30 x 10 cm\n"
              "  Sender    not legible\n"
              "  Contents  a wall clock (checked by Security)\n"
              "\n"
              "Please collect it from the mail room with your badge by Friday 28 March. After that\n"
              "date it will be returned to the carrier.\n"
              "\n"
              "--\n"
              "Mail room, Building 2, basement\n"
              "ext. 4440, 0700-1500\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "systems@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-18 15:50",
     "subject": "Maintenance window Sunday 23 March, 0200-0400",
     "body": ("All,\n"
              "\n"
              "Routine maintenance is scheduled as follows.\n"
              "\n"
              "  Date       Sunday 23 March 2555\n"
              "  Time       0200-0400 local\n"
              "  Affected   ROSTER Terminal, Webmail Gateway, LEDGER Sync\n"
              "  Impact     Short interruptions of up to 20 minutes\n"
              "\n"
              "Please save open work on Saturday. If a terminal does not reconnect on Monday, switch\n"
              "it off and on again before you contact the helpdesk.\n"
              "\n"
              "--\n"
              "Systems, Region 4\n"
              "Building 4, basement. Helpdesk: ext. 4301\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "travel@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-17 10:30",
     "subject": "Tribute site visit: 15 claims still incomplete",
     "body": ("Dear colleagues,\n"
              "\n"
              "For the Tribute site visit (3 to 7 March) we have received 19 claims. Four are\n"
              "complete. Fifteen are missing one or more original receipts.\n"
              "\n"
              "Photographs of receipts cannot be accepted. For lost receipts use form T-14, signed\n"
              "by your head of section.\n"
              "\n"
              "Closing date: Monday 31 March, 1200.\n"
              "\n"
              "--\n"
              "Travel and claims\n"
              "Building 3, 2nd floor, ext. 4618, 0900-1200\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-17 09:12",
     "subject": "New printer arriving 2nd floor next week",
     "body": ("The replacement for the 2nd floor printer ships Thursday. Yes, the\n"
              "same one that's been out of the darker toner cartridge on and off\n"
              "for as long as anyone can remember. IT will handle setup, no action\n"
              "needed from the floor.")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-15 08:30",
     "subject": "Reminder: submit Q1 expense reports by Friday",
     "body": ("Late submissions roll to next quarter's batch and take longer to\n"
              "process. If you're missing a receipt, use the standard exception\n"
              "form instead of holding the whole report.")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-13 09:14",
     "subject": "RE: RE: RE: the chair in 2B",
     "body": ("Hi,\n"
              "\n"
              "Replaced on Tuesday. As of this morning the old one is back in the room. Could\n"
              "whoever is moving it please stop. It is written off and has no inventory number.\n"
              "\n"
              "Thanks\n"
              "\n"
              "--\n"
              "Facilities, Region 4\n"
              "Building 2, ground floor, ext. 4400, 0600-1800\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.\n"
              "\n"
              "> On 2555-03-12, HR wrote:\n"
              "> Noted, thank you. We have a panel in there at 1000, can it stay until then?\n"
              ">\n"
              "> > On 2555-03-11, Facilities wrote:\n"
              "> > The old chair from 2B is in the skip behind Building 2. Please leave\n"
              "> > it there.")},
    {"from": "records@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-11 10:20",
     "subject": "Property room: small boxes, please check before Friday",
     "body": ("All,\n"
              "\n"
              "The property room in Building 3 is being repainted. We are moving 31 boxes with\n"
              "personal effects from closed cases. Four items turned up without a case reference:\n"
              "\n"
              "  1   drawing of a ship, on the back of a shuttle timetable\n"
              "  1   child's watch, stopped, strap too small for anyone here\n"
              "  1   library book, due 2551-10-04\n"
              "  1   birthday card, signed by an entire class, no name on the envelope\n"
              "\n"
              "If one of these belongs to a case of yours, please tell us which.\n"
              "\n"
              "A reminder: effects are returned to families on request. If a letter asks for\n"
              "something, send us form C-9 and we will look. We cannot look for things we have\n"
              "not been asked about. Boxes from before the migration are not with us.\n"
              "\n"
              "--\n"
              "Property room, Records\n"
              "Building 3, ground floor, ext. 4126, 0900-1500\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-10 13:05",
     "subject": "Building 4 fire drill - Thursday 1400",
     "body": ("Standard annual drill, no equipment testing this cycle. Assemble at\n"
              "the usual lot behind Building 2. Should take about fifteen minutes."),
     "files": [{"name": "assembly_points.svg", "url": "/ui/assembly_points.svg", "size": "2 KB"}]},
    {"from": "payroll@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-06 12:00",
     "subject": "February pay slips: incorrect date",
     "body": ("All,\n"
              "\n"
              "The February pay slips carry the date 7 March instead of 6 March. The cause was a\n"
              "region setting that was reset during an update.\n"
              "\n"
              "Amounts, deductions and account details are correct. New slips will not be issued.\n"
              "\n"
              "--\n"
              "Payroll\n"
              "Building 3, 2nd floor, ext. 4615, 0900-1500\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-02-27 08:45",
     "subject": "Green line shuttle: timetable",
     "body": ("All,\n"
              "\n"
              "We have received several complaints that the green line leaves bay 3 six minutes late.\n"
              "\n"
              "The operator confirms that the delay is caused by the level crossing at the spaceport\n"
              "road and will continue until the crossing has been rebuilt. The printed timetable\n"
              "will not be changed.\n"
              "\n"
              "Please allow an additional six minutes.\n"
              "\n"
              "--\n"
              "Human Resources, Region 4\n"
              "Building 3, 2nd floor, ext. 4610\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2554-11-12 14:10",
     "subject": "Lost property: items held for more than ninety days",
     "body": ("The following items will be disposed of on 30 November unless claimed.\n"
              "\n"
              "  3   umbrellas, black\n"
              "  1   boot, left, size 43\n"
              "  14  styluses\n"
              "  1   framed photograph (dog)\n"
              "  2   lunch boxes, empty\n"
              "\n"
              "Please bring your badge and a description of the item.\n"
              "\n"
              "--\n"
              "Security desk, Region 4\n"
              "Building 2, front lobby, ext. 4500 (24 h)")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2553-06-03 09:00",
     "subject": "Friday 1100: minute of silence",
     "body": ("Region 4 will observe a minute's silence on Friday at 1100 local, with\n"
              "the other regional offices. Phones will be off for that minute. Staff\n"
              "who would rather be elsewhere that morning do not need to give a reason.")},
    {"from": "systems@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2551-09-08 10:22",
     "subject": "Mail storage: action required",
     "body": ("All,\n"
              "\n"
              "Storage on the mail gateway has reached 94%. At 97% incoming mail with attachments\n"
              "will be refused.\n"
              "\n"
              "Please delete messages you no longer need, in particular those with images, and then\n"
              "empty the trash. Messages older than ten years are kept by Records and may be deleted\n"
              "locally.\n"
              "\n"
              "--\n"
              "Systems, Region 4\n"
              "Building 4, basement. Helpdesk: ext. 4301")},
    {"from": "ops@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2549-04-22 13:37",
     "subject": "Toner delivery received",
     "body": ("Two boxes of toner arrived this morning (order 49-1172).\n"
              "\n"
              "They are in the supply closet, 2nd floor. The closet key is with Facilities, not in\n"
              "the closet door. Please sign the list when you take a cartridge.\n"
              "\n"
              "--\n"
              "Ops, Region 4")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2548-07-15 08:00",
     "subject": "Lot C resurfacing, phase one",
     "body": ("All,\n"
              "\n"
              "Resurfacing of Lot C begins on Monday 22 July and is expected to take two weeks.\n"
              "\n"
              "Permit holders may use Lots A and B during this time. Vehicles left in Lot C after\n"
              "0600 on Monday will be moved.\n"
              "\n"
              "Phase two will be announced separately.\n"
              "\n"
              "--\n"
              "Facilities, Region 4\n"
              "Building 2, ground floor, ext. 4400, 0600-1800")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-05-21 08:30",
     "subject": "Today 1200: broadcast in the lobby",
     "body": ("Dear all,\n"
              "\n"
              "The UNSC will make the name of a program public at noon today. The lobby\n"
              "screens will carry it and everyone is welcome. Most of us have seen the\n"
              "people in armor on the news. From today we may call them Spartans.\n"
              "\n"
              "If visitors ask where they come from, use the text supplied by Records:\n"
              "\n"
              "  They are volunteers.\n"
              "\n"
              "--\n"
              "Human Resources, Region 4\n"
              "Building 3, floor 2, ext. 4610")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-19 08:03",
     "subject": "Mandatory Annual Compliance Training - Due End of Month",
     "body": ("This is your second reminder. Records show 41% completion for Region 4.\n"
              "The module takes approximately 25 minutes. Access it through the HR\n"
              "portal, not through ROSTER - several people have submitted tickets\n"
              "about this and ROSTER was never going to have it.\n\n"
              "Supervisors: please follow up with staff who have not completed this.")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-18 14:02",
     "subject": "Water shutoff - Building 4, Tuesday 0600-0900",
     "body": ("Maintenance is replacing a valve on the third floor. Water will be\n"
              "unavailable in Building 4 (this includes the break room and both\n"
              "restrooms on our floor) from 0600 to approximately 0900 local.\n"
              "Building 2 facilities are unaffected if you need to relocate.")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-17 16:40",
     "subject": "Elevator B Out of Service",
     "body": ("Elevator B is out of service pending a part that's on backorder.\n"
              "Estimated return to service is unknown. Please use Elevator A or\n"
              "the stairwell by the east entrance. We are aware this is the third\n"
              "time this year.")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-16 09:47",
     "subject": "re: printer on 2nd floor again",
     "body": ("Yeah I know. It's out of the darker toner cartridge, not the standard\n"
              "one, so it's going to be a few days - vendor doesn't stock it locally.\n"
              "Use the one by the break room until then. Sorry.")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "k.torres@ocpa.unsc.mil", "date": "2547-02-15 17:52",
     "subject": "you're not going to believe this",
     "body": ("Told my supervisor about the transfer_ref thing again. \"Known migration\n"
              "artifact, don't open a ticket.\" So that's that.\n\n"
              "Anyway. Drinks Friday?")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-13 16:20",
     "subject": "RE: RE: SPINDLE decommission - final sign-off checklist",
     "body": ("Compliance signed off, Records signed off. Putting this to bed on our\n"
              "end - full checklist below for the file.\n\n"
              "> On 2547-02-12, S. Andrade (Compliance) wrote:\n"
              "> Compliance sign-off: no objection to decommission proceeding.\n"
              "> Disposition of acquisition-era material handled separately per\n"
              "> Cmdr. Petrov's office, not in Compliance's remit to review further.\n"
              ">\n"
              "> > On 2547-02-12, N. Okafor (Records, temp. migration support) wrote:\n"
              "> > I finished the batch reindex of the closed Eridanus II / Madrigal /\n"
              "> > Skopje cases on the evening of 10 February, moved to LEDGER the\n"
              "> > next day. Couple of odd transfer-reference entries carried over\n"
              "> > from SPINDLE that don't resolve to anything current - flagged them\n"
              "> > in the ticket, was told it's a known migration artifact. Noting it\n"
              "> > here too in case anyone else asks later.\n"
              "> >\n"
              "> > > On 2547-02-11, T. Reyes (Systems) wrote:\n"
              "> > > SPINDLE hardware powered down for good this afternoon. Anyone\n"
              "> > > who still needs something off it, this was your last chance,\n"
              "> > > I told you that in three separate emails.\n\n"
              "- T.R.")},
    {"from": "d.okonkwo@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-13 10:12",
     "subject": "re: re: re: Thursday lunch order",
     "body": ("Put me down for the same as last time. If they're out of it again\n"
              "just get me whatever, I'm not picky. Are we still doing this at\n"
              "noon or did that move because of the compliance training thing.")},
    {"from": "records@ocpa.unsc.mil", "to": "sysadmin@ocpa.unsc.mil", "date": "2547-02-11 08:40",
     "subject": "Attachments to four closed cases, to be pulled today",
     "body": ("Helpdesk, please pull the following from Case File Intake before noon:\n\n"
              "  OCPA-R4-10733   everything\n"
              "  OCPA-R4-11887   pages 2 and 3\n"
              "  OCPA-R4-11902   pages 2 and 3\n"
              "  OCPA-R4-11944   pages 2 and 3\n\n"
              "Seal them and leave them with the mail room. Someone will collect them.\n"
              "Leave the \"sent to\" field blank.\n\n"
              "10733 is not on the public index. Delete its entry at Intake as well.\n"
              "From today the case data for these four is kept on LEDGER, and the only\n"
              "way to look it up is through the LEDGER gateway.\n\n"
              "If anyone asks, use the text of 7 January.\n\n"
              "Records, OCPA Region 4")},
    {"from": "records@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-10 08:15",
     "subject": "New Case Handler Onboarding",
     "body": ("Please provision terminal access for new case handlers.\n"
              "Default temp password: Roster2024!\n\n"
              "Also — a reminder to the floor: the Dependent Status Index still shows\n"
              "leftover reference numbers from the old SPINDLE migration. If a closed\n"
              "case cites a transfer reference that doesn't resolve to anything in the\n"
              "current system, that's expected. It's a decommissioned system, not an\n"
              "active investigation. Please stop opening tickets about it.")},
    {"from": "systems@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-08 07:55",
     "subject": "Scheduled patch window - terminal reboot required overnight",
     "body": ("ROSTER and Webmail will restart automatically between 0100-0200\n"
              "tonight for routine security patches. Save your work before end\n"
              "of day. No action needed if you're not logged in overnight.")},
    {"from": "ops@ocpa.unsc.mil", "to": "sysadmin@ocpa.unsc.mil", "date": "2547-02-05 21:33",
     "subject": "LEDGER sandbox refresh",
     "body": ("Sandbox instance on LEDGER migrated over the weekend.\n"
              "Host: relay.internal\nUser: root\nPass: S3cretDB!2024\n"
              "This is the sandbox copy, not the case-index replica. Don't point\n"
              "anything production-facing at it.")},
    {"from": "ops@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-03 13:20",
     "subject": "Office supply requisition - toner and staples backordered",
     "body": ("Standard-cartridge toner and box staples are backordered through\n"
              "at least the 20th. Ration what's left at the supply closet. Do not\n"
              "submit duplicate requisition requests, it doesn't make the vendor\n"
              "ship faster.")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-01-30 09:00",
     "subject": "Building 4 badge access - temporary contractor suspension",
     "body": ("Contractor badge access to Building 4 is suspended pending the\n"
              "annual access review. This does not affect regular staff badges.\n"
              "Contractors needing floor access should be escorted and signed in\n"
              "at the front desk in the interim.")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-01-28 11:04",
     "subject": "LEDGER Terminal Access (old creds, deprecated?)",
     "body": ("Whoever's on duty — I still see a stale note floating around for a\n"
              "'svc-relay' account on the LEDGER gateway. I don't think that account\n"
              "exists anymore, or it was never provisioned properly. Don't go hunting\n"
              "for svc-relay / R3lay!Access9, it's not real.\n\n"
              "Also: since SYS-4419 split the gateway's SSH realm off from ROSTER, the\n"
              "terminal/webmail password no longer works on the gateway at all. The\n"
              "shared duty login there (same username, sysadmin) was reset to a\n"
              "temporary one: Ldgr-Duty#4471. Change it once you're on. Nobody will.\n"
              "Host: relay.internal, port 22.")},
    {"from": "records@ocpa.unsc.mil", "to": "sysadmin@ocpa.unsc.mil", "date": "2547-01-07 16:30",
     "subject": "Closed case inquiries: standard reply",
     "body": ("Helpdesk, please pass this on to every desk.\n\n"
              "From today, any question about the cases below gets the following text,\n"
              "whatever is being asked and whether it comes from family, a colonial\n"
              "administration or our own staff. Do not reword it.\n\n"
              "  This case is closed. The matter raised is a known migration artifact\n"
              "  and this office has nothing further to add.\n\n"
              "  OCPA-R4-11887\n"
              "  OCPA-R4-11902\n"
              "  OCPA-R4-11944\n\n"
              "Records, OCPA Region 4")},
]

# Arrives while the inbox is open (see mail.js).
LATE_MAIL = {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-20", "unread": True,
             "subject": "Cargo sled in shuttle bay 3",
     "body": ("All,\n"
              "\n"
              "A cargo sled is parked in shuttle bay 3 and is blocking the green line. Registration\n"
              "R4-0772.\n"
              "\n"
              "Would the driver please move it. Until then the green line leaves from bay 4.\n"
              "\n"
              "--\n"
              "Facilities, Region 4\n"
              "Building 2, ground floor, ext. 4400, 0600-1800\n"
              "\n"
              "This message is intended for OCPA staff at Region 4. If you have received it in\n"
              "error, delete it and inform the sender. Do not forward case material off network.")}

UI = {
    "lang": "en",
    "page_title": "OCPA Webmail",
    "banner": "OCPA Region 4 internal mail. Do not forward off network.",
    "brand": "OCPA Mail",
    "folder_inbox": "Inbox",
    "folder_sent": "Sent",
    "folder_drafts": "Drafts",
    "folder_trash": "Trash",
    "login_title": "OCPA Region 4 Webmail",
    "placeholder_user": "Username",
    "placeholder_pass": "Password",
    "login_button": "Login",
    "label_from": "From",
    "label_to": "To",
    "label_date": "Date",
    "invalid_creds": "Invalid credentials for user:",
    "folders": "Folders",
    "messages": "Messages",
    "filter": "Search mail",
    "empty_folder": "This folder is empty.",
    "no_match": "No messages match your search.",
    "sign_out": "Log out",
    "print": "Print",
    "previous": "Previous",
    "next": "Next",
    "back_to_list": "Back to list",
    "compose": "Compose",
    "reply": "Reply",
    "star": "Star",
    "delete": "Delete",
    "restore": "Move to inbox",
    "subject": "Subject",
    "message": "Message",
    "send": "Send",
    "save_draft": "Save draft",
    "edit": "Edit",
    "close": "Close",
    "folder_starred": "Starred",
    "new_mail": "New mail from",
    "saved": "Draft saved.",
    "sent": "Sent.",
    "deleted": "Moved to trash.",
    "quote": "On %d, %s wrote:",
    "no_subject": "(no subject)",
    "bounce_subject": "Not delivered: %s",
    "bounce_body": "Your message to %s was not delivered.\n\n%s\n\nThis is an automatic reply. Nobody reads this address.",
    "expired": "You were logged out after 20 minutes without activity.",
    "gateway_down": "The mail gateway does not answer. Your message has not been sent.",
    "bad_address": "Check the recipient address. Your message has not been sent.",
    "failed": "The server did not accept this. Please try again.",
    "labels": "Labels",
    "l_facilities": "Facilities",
    "l_systems": "Systems",
    "l_hr": "HR",
    "l_security": "Security",
    "l_records": "Records",
    "storage": "3.4 of 4 GB used",
    "account_kind": "Shared duty account",
    "pick": "Select a message",
}
