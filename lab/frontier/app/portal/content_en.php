<?php
// English content pack for the ROSTER terminal. Selected at Docker build
// time (see Dockerfile ARG LANG) - the running app never branches on
// language, it just gets whichever content_*.php the image was built with.

$DEPENDENT_INDEX = array(
    array('name' => 'Eli Okafor', 'colony' => 'Eridanus II', 'case_ref' => 'OCPA-R4-11902',
          'status' => 'Case Closed - Deceased (medical, age 6)', 'image' => 'case_okafor.png',
          'transfer_ref' => 'SPINDLE-7-0119'),
    array('name' => 'Talia Wren', 'colony' => 'Madrigal', 'case_ref' => 'OCPA-R4-11944',
          'status' => 'Case Closed - Deceased (medical, age 6)', 'image' => 'case_wren.png',
          'transfer_ref' => 'SPINDLE-7-0142'),
    array('name' => 'Dominic Farrow', 'colony' => 'Skopje', 'case_ref' => 'OCPA-R4-11887',
          'status' => 'Case Closed - Deceased (medical, age 6)', 'image' => 'case_farrow.png',
          'transfer_ref' => 'SPINDLE-7-0087'),
    array('name' => 'Priya Anand', 'colony' => 'Eridanus II', 'case_ref' => 'OCPA-R4-12210',
          'status' => 'Active - standard dependent case', 'image' => 'case_anand.png'),
    array('name' => 'Marcus Webb', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-12551',
          'status' => 'Active - standard dependent case', 'image' => 'case_webb.png'),
    array('name' => 'Dana Song', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-12608',
          'status' => 'Active - standard dependent case', 'image' => 'case_song.png'),
    array('name' => 'Theo Alvarez', 'colony' => 'Eridanus II', 'case_ref' => 'OCPA-R4-12439',
          'status' => 'Case Closed - Family relocated off-colony', 'image' => 'case_alvarez.png'),
    array('name' => 'Ines Halloran', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-18204',
          'status' => 'Active - standard dependent case', 'image' => 'case_halloran.png'),
    array('name' => 'Tobias Renner', 'colony' => 'Cascade', 'case_ref' => 'OCPA-R4-18366',
          'status' => 'Active - standard dependent case', 'image' => 'case_renner.png'),
    array('name' => 'Mei-Lin Tran', 'colony' => 'Emerald Cove', 'case_ref' => 'OCPA-R4-17212',
          'status' => 'Case Closed - Aged out of dependent status', 'image' => 'case_tran.png'),
    array('name' => 'Yusuf Adeyemi', 'colony' => 'Sedra', 'case_ref' => 'OCPA-R4-19027',
          'status' => 'Active - standard dependent case', 'image' => 'case_adeyemi.png'),
    array('name' => 'Clara Nilsen', 'colony' => 'Concord', 'case_ref' => 'OCPA-R4-17730',
          'status' => 'Active - guardian change pending', 'image' => 'case_nilsen.png'),
    array('name' => 'Oskar Lindqvist', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-16894',
          'status' => 'Case Closed - Aged out of dependent status', 'image' => 'case_lindqvist.png'),
    array('name' => 'Amara Diallo', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-19555',
          'status' => 'Active - standard dependent case', 'image' => 'case_diallo.png'),
    array('name' => 'Rafael Quiroga', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-18811',
          'status' => 'Case Closed - Duplicate file, handled by Region 2', 'image' => 'case_quiroga.png'),
    array('name' => 'Hana Kobayashi', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-20318',
          'status' => 'Active - standard dependent case', 'image' => 'case_kobayashi.png'),
    array('name' => 'Jonah Pruitt', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-17306',
          'status' => 'Case Closed - Family relocated off-colony', 'image' => 'case_pruitt.png'),
    array('name' => 'Sadia Rahman', 'colony' => 'Cascade', 'case_ref' => 'OCPA-R4-20077',
          'status' => 'Active - standard dependent case', 'image' => 'case_rahman.png'),
    array('name' => 'Leif Andersson', 'colony' => 'Emerald Cove', 'case_ref' => 'OCPA-R4-18642',
          'status' => 'Active - standard dependent case', 'image' => 'case_andersson.png'),
    array('name' => 'Noor Haddad', 'colony' => 'Sedra', 'case_ref' => 'OCPA-R4-20744',
          'status' => 'Active - standard dependent case', 'image' => 'case_haddad.png'),
    array('name' => 'Victor Salinas', 'colony' => 'Concord', 'case_ref' => 'OCPA-R4-18290',
          'status' => 'Case Closed - Guardian reinstated', 'image' => 'case_salinas.png'),
    array('name' => 'Grace Ellery', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-19312',
          'status' => 'Active - standard dependent case', 'image' => 'case_ellery.png'),
    array('name' => 'Emre Yildiz', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-17488',
          'status' => 'Active - address verification overdue', 'image' => 'case_yildiz.png'),
    array('name' => 'Lucia Ferrante', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-21163',
          'status' => 'Active - standard dependent case', 'image' => 'case_ferrante.png'),
    array('name' => 'Daniel Achterberg', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-16577',
          'status' => 'Case Closed - Aged out of dependent status', 'image' => 'case_achterberg.png'),
);

$NAV = array(
    'home' => 'Home',
    'search' => 'Dependent Status Index',
    'ping' => 'Network Diagnostics',
    'notes' => 'Support Tickets',
    'services' => 'Building Services',
);

// Routed but not in the navigation - see index.php.
$UNLISTED = array(
    'upload' => 'Case File Intake',
);

// base is the typical response time in ms that the status chart varies around.
$SERVICES = array(
    array('name' => 'ROSTER Terminal', 'status' => 'ok', 'base' => 38),
    array('name' => 'Webmail Gateway', 'status' => 'ok', 'base' => 52),
    array('name' => 'LEDGER Sync', 'status' => 'ok', 'base' => 117),
    array('name' => 'Case File Intake', 'status' => 'degraded', 'base' => 640),
);

$TIPS = array(
    'Case reference numbers follow OCPA-R{region}-{5 digits}. Bookmark frequent lookups instead of re-searching each time.',
    'Terminal sessions expire after 20 minutes idle. Save case notes before stepping away.',
    'Support Tickets is monitored by Systems on business days only. For urgent access issues, use the Building 2 helpdesk in person.',
    'Scanned intake files over 25MB may time out on upload. Split large case files before submitting.',
);

$NOTICES = array(
    array('date' => '2555-03-20', 'from' => 'facilities', 'text' => 'Loading dock camera is still offline. The vendor has been out twice. Deliveries should ring the bell, not wave.'),
    array('date' => '2555-03-19', 'from' => 'hr', 'text' => 'Annual badge photo retake week - sign-up sheet at the Facilities desk, Building 2.'),
    array('date' => '2555-03-18', 'from' => 'systems', 'text' => 'Scheduled maintenance window, Sun 0200-0400 - terminal may be briefly unavailable.'),
    array('date' => '2555-03-17', 'from' => 'facilities', 'text' => 'Found in the Building 3 stairwell: one left glove, grey, child size. At the Facilities desk until Friday.'),
    array('date' => '2555-03-16', 'from' => 'hr', 'text' => 'Travel claims for the Tribute site visit need the original receipts. Photos of receipts are not receipts.'),
    array('date' => '2555-03-14', 'from' => 'facilities', 'text' => 'Cafeteria closed for deep clean, Thu 1100-1400. Vending machines on 2nd and 4th floor unaffected.'),
    array('date' => '2555-03-13', 'from' => 'security', 'text' => 'Tailgating at the Lot C turnstile is up again. One badge, one person, including people you know.'),
    array('date' => '2555-03-11', 'from' => 'facilities', 'text' => 'Building 3 elevator inspection, Wed 0800-1200 - use the east stairwell during that window.'),
    array('date' => '2555-03-09', 'from' => 'facilities', 'text' => 'Water shutoff, Building 4, Tue 0600-0900 - see Support Tickets for details.'),
    array('date' => '2555-03-08', 'from' => 'records', 'text' => 'Address verification letters for Gao go out this week. Expect a slow phone queue until the 22nd.'),
    array('date' => '2555-03-06', 'from' => 'facilities', 'text' => 'Lot C resurfacing complete. Standard permit parking resumes Monday.'),
    array('date' => '2555-03-04', 'from' => 'systems', 'text' => 'The clock in conference room 2B runs eleven minutes fast. It is not on the network and we do not know how to set it.'),
    array('date' => '2555-02-27', 'from' => 'records', 'text' => 'Reminder: Case File Intake is the only channel for adding or amending documentation on an existing case. Records cannot act on paperwork received any other way.'),
    array('date' => '2555-02-24', 'from' => 'security', 'text' => 'Visitor lanyards are green from 1 March. Hand in blue ones at either front desk.'),
    array('date' => '2555-02-19', 'from' => 'hr', 'text' => 'Region 4 quarterly all-hands moved to the 25th, same time, same room.'),
);

// Site cameras, looped recordings under assets/ui. No file: camera is down.
$CAMERAS = array(
    array('file' => 'cam_lobby', 'name' => 'Building 2 lobby', 'no' => '02'),
    array('file' => 'cam_grounds', 'name' => 'Courtyard', 'no' => '05'),
    array('file' => 'cam_perimeter', 'name' => 'North perimeter', 'no' => '07'),
    array('file' => 'cam_terminal', 'name' => 'Transit terminal roof', 'no' => '11'),
    array('file' => '', 'name' => 'Loading dock', 'no' => '09'),
);

// Leaves every `every` minutes, first at `offset` past midnight.
$SHUTTLES = array(
    array('line' => 'blue', 'route' => 'Blue', 'to' => 'Transit terminal', 'bay' => '1', 'every' => 20, 'offset' => 4, 'late' => 0),
    array('line' => 'blue', 'route' => 'Blue', 'to' => 'Lot C and Lot D', 'bay' => '2', 'every' => 15, 'offset' => 9, 'late' => 0),
    array('line' => 'green', 'route' => 'Green', 'to' => 'Elysium City centre', 'bay' => '3', 'every' => 30, 'offset' => 12, 'late' => 6),
    array('line' => 'grey', 'route' => 'Grey', 'to' => 'Spaceport, staff gate', 'bay' => '4', 'every' => 60, 'offset' => 41, 'late' => 0),
    array('line' => 'amber', 'route' => 'Amber', 'to' => 'Residential blocks 7 to 12', 'bay' => '1', 'every' => 45, 'offset' => 33, 'late' => 0),
);

$MENU = array(
    'Monday' => array('Lentil soup', 'Pasta bake', 'Grilled moa and rice'),
    'Tuesday' => array('Tomato soup', 'Bean chilli', 'Fish pie, probably fish'),
    'Wednesday' => array('Leek and potato soup', 'Noodles with greens', 'Moa stew'),
    'Thursday' => array('Soup only, kitchen closes 1100', 'Cold sandwiches'),
    'Friday' => array('Mushroom soup', 'Curry, mild', 'Curry, not mild', 'Leftover moa'),
);

$DIRECTORY = array(
    array('name' => 'Case Services', 'ext' => '4100', 'where' => 'Building 4, 1st floor', 'hours' => '0730-1800'),
    array('name' => 'Records', 'ext' => '4120', 'where' => 'Building 4, 2nd floor', 'hours' => '0800-1700'),
    array('name' => 'Records Compliance', 'ext' => '4128', 'where' => 'Building 4, 2nd floor', 'hours' => '0800-1600'),
    array('name' => 'Systems', 'ext' => '4300', 'where' => 'Building 4, basement', 'hours' => '0800-1700'),
    array('name' => 'Helpdesk', 'ext' => '4301', 'where' => 'Building 2, ground floor', 'hours' => '0700-1900'),
    array('name' => 'Facilities', 'ext' => '4400', 'where' => 'Building 2, ground floor', 'hours' => '0600-1800'),
    array('name' => 'Security desk', 'ext' => '4500', 'where' => 'Building 2, front lobby', 'hours' => '24 h'),
    array('name' => 'Human Resources', 'ext' => '4610', 'where' => 'Building 3, 2nd floor', 'hours' => '0830-1630'),
    array('name' => 'Payroll', 'ext' => '4615', 'where' => 'Building 3, 2nd floor', 'hours' => '0900-1500'),
    array('name' => 'Travel and claims', 'ext' => '4618', 'where' => 'Building 3, 2nd floor', 'hours' => '0900-1200'),
    array('name' => 'Mail room', 'ext' => '4440', 'where' => 'Building 2, basement', 'hours' => '0700-1500'),
    array('name' => 'Cafeteria', 'ext' => '4450', 'where' => 'Building 2, 1st floor', 'hours' => '0630-1430'),
    array('name' => 'Medical room', 'ext' => '4700', 'where' => 'Building 3, ground floor', 'hours' => '0800-1700'),
    array('name' => 'Interpreting', 'ext' => '4180', 'where' => 'Building 4, 1st floor', 'hours' => '0900-1700'),
);

// Three are open, which is the number the home page gives.
$TICKETS = array(
    array('id' => 'SUP-3318', 'date' => '2555-03-18', 'state' => 'open', 'team' => 'Facilities', 'title' => 'Loading dock camera: no signal', 'log' => array(array('who' => 'Dock', 'text' => 'Picture went out around 0540. Power light is on.'), array('who' => 'Facilities', 'text' => 'Vendor swapped the cable. Vendor now says it was not the cable.'))),
    array('id' => 'SUP-3315', 'date' => '2555-03-17', 'state' => 'open', 'team' => 'Systems', 'title' => 'Intake scanner jams on wide-format paper', 'log' => array(array('who' => 'Records', 'text' => 'Third time this week. It eats the corner and then says the tray is empty.'), array('who' => 'Systems', 'text' => 'Rollers ordered. Trim to standard width until then.'))),
    array('id' => 'SUP-3309', 'date' => '2555-03-14', 'state' => 'open', 'team' => 'Facilities', 'title' => 'Building 4, 3rd floor: hot water is only hot', 'log' => array(array('who' => 'HR', 'text' => 'There is no cold. The label says cold.'), array('who' => 'Facilities', 'text' => 'Valve fitted backwards after last week\'s shutoff. Plumber booked for Tuesday.'))),
    array('id' => 'SUP-3301', 'date' => '2555-03-12', 'state' => 'closed', 'team' => 'Systems', 'title' => 'Index search slow on Monday mornings', 'log' => array(array('who' => 'Case Services', 'text' => 'Takes eight or nine seconds before 0900.'), array('who' => 'Systems', 'text' => 'Weekend backup was still running. Moved to Saturday.'))),
    array('id' => 'SUP-3297', 'date' => '2555-03-11', 'state' => 'closed', 'team' => 'Facilities', 'title' => 'Chair in 2B sinks', 'log' => array(array('who' => 'Case Services', 'text' => 'Slowly. You do not notice until you cannot see the table.'), array('who' => 'Facilities', 'text' => 'Replaced. Please stop moving the old one back in.'))),
    array('id' => 'SUP-3290', 'date' => '2555-03-07', 'state' => 'closed', 'team' => 'Systems', 'title' => 'Booking calendar shows Tribute time', 'log' => array(array('who' => 'HR', 'text' => 'All-hands is showing as 0300.'), array('who' => 'Systems', 'text' => 'Region setting was reset by the update. Fixed for everyone, sign in again.'))),
    array('id' => 'SUP-3284', 'date' => '2555-03-05', 'state' => 'closed', 'team' => 'Security', 'title' => 'Lot C gate opens for anyone', 'log' => array(array('who' => 'Security', 'text' => 'Including a delivery drone.'), array('who' => 'Facilities', 'text' => 'Sensor was looking at its own reflection in a puddle. Re-aimed.'))),
    array('id' => 'SUP-3279', 'date' => '2555-03-03', 'state' => 'closed', 'team' => 'Facilities', 'title' => 'Coffee machine, 4th floor, descale light', 'log' => array(array('who' => 'HR', 'text' => 'It has been on since January.'), array('who' => 'Facilities', 'text' => 'Descaled. The light is a separate problem.'))),
    array('id' => 'SUP-3266', 'date' => '2555-02-26', 'state' => 'closed', 'team' => 'Systems', 'title' => 'Printer on 2nd floor prints everything in light grey', 'log' => array(array('who' => 'Records', 'text' => 'Darker toner is out again.'), array('who' => 'Systems', 'text' => 'Replacement printer approved. Ships in March.'))),
    array('id' => 'SUP-3251', 'date' => '2555-02-20', 'state' => 'closed', 'team' => 'Security', 'title' => 'Badge reader, east stairwell, beeps twice', 'log' => array(array('who' => 'Security', 'text' => 'One beep is accepted, two is refused, this one does both.'), array('who' => 'Systems', 'text' => 'Firmware updated.'))),
);

$STATS = array(
    'Active dependent cases' => 142,
    'Closed this quarter' => 38,
    'Pending review' => 6,
    'Open support tickets' => 3,
);

$STR = array(
    'lang' => 'en',
    'html_title' => 'ROSTER, OCPA Region 4',
    'topbar' => 'UNSC OCPA network. Authorized personnel only. Activity is logged (Reg. 4 Systems Directive 09).',
    'skip' => 'Skip to main content',
    'nav_label' => 'Main',
    'crumbs_label' => 'Breadcrumb',
    'crumb_root' => 'ROSTER',
    'session' => 'Session: duty-terminal-04',
    'last_login' => 'Last login: 2555-03-19 07:45',
    'footer_version' => 'ROSTER Terminal v2.1',
    'footer' => 'OCPA Region 4. Do not forward case material off-network.',
    'stats_heading' => 'Caseload',
    'status_ok' => 'Online',
    'status_degraded' => 'Degraded',
    'field_name' => 'Name',
    'file_card' => 'File card',
    'search_label' => 'Name, colony or case reference',
    'upload_label' => 'Scanned document',
    'ping_label' => 'Hostname or IP',
    'page_title_not_found' => 'Not Found',
    'brand_name' => 'ROSTER Terminal',
    'brand_sub' => 'OCPA · Region 4',
    'rail_system_status' => 'System Status',
    'rail_terminal_tip' => 'Terminal Tip',

    // home
    'system_notices' => 'System Notices',
    'quick_links' => 'Quick Links',
    'quicklink_search' => 'Dependent Status Index',
    'quicklink_notes' => 'Support Tickets',
    'quicklink_webmail' => 'Webmail',

    // search
    'field_colony' => 'Colony of record',
    'field_case_ref' => 'Case reference',
    'field_status' => 'Status',
    'field_transfer_ref' => 'Internal transfer ref',
    'search_intro' => 'Search by dependent name, colony of record, or case reference number.',
    'search_submit' => 'Search',
    'search_results_for' => 'Results for:',
    'search_no_results' => 'No records found matching your query in the current index.',

    // upload
    'upload_intro' => 'Submit or resubmit intake material for a case file - scanned correspondence, medical transfer notes, or amended closure documentation. This is the only way anything gets added to a case record once it has been closed.',
    'upload_blocked_ext' => 'Intake rejected: file type not permitted.',
    'upload_rejected' => "Intake rejected: file does not appear to be a valid scanned image.",
    'upload_indexed' => 'File indexed:',
    'upload_failed' => 'Intake failed.',
    'upload_submit' => 'Submit',

    // ping
    'ping_intro' => 'Legacy tool left over from the ROSTER migration. Reach out to Systems if it misbehaves.',
    'ping_submit' => 'Ping',
    'ping_invalid' => 'Invalid hostname or IP.',

    // notes
    'notes_link_welcome' => 'Onboarding Note (T. Reyes)',
    'notes_link_todo' => 'Open Items — Systems',
    'notes_reyes_name' => 'T. Reyes',
    'notes_reyes_dept' => 'Systems · ROSTER / LEDGER',
    'notes_not_found' => 'File not found.',

    'page_not_found' => 'Page not found.',

    // live parts
    'field_name_dept' => 'Department',
    'topclock' => 'Station time',
    'nf_all' => 'All',
    'nf_facilities' => 'Facilities',
    'nf_systems' => 'Systems',
    'nf_hr' => 'HR',
    'nf_security' => 'Security',
    'nf_records' => 'Records',
    'notice_filter' => 'Show notices from',
    'pause_motion' => 'Pause motion',
    'play_motion' => 'Resume motion',
    'map_heading' => 'Cases by colony',
    'map_help' => 'Select a colony to list its cases. Drag to turn the chart. Positions are schematic.',
    'map_case' => 'case',
    'map_cases' => 'cases',
    'browse' => 'Browse by colony',
    'latency' => 'Response time, last two minutes',
    'cams_heading' => 'Site cameras',
    'cams_all' => 'All site cameras',
    'cam' => 'Camera',
    'cam_offline' => 'No signal. Reported in SUP-3318.',
    'cam_enlarge' => 'Enlarge',
    'close' => 'Close',
    'services_intro' => 'Cameras, shuttles, food and phone numbers for the Region 4 site.',
    'shuttle_heading' => 'Staff shuttles',
    'shuttle_route' => 'Route',
    'shuttle_to' => 'To',
    'shuttle_bay' => 'Bay',
    'shuttle_every' => 'Runs',
    'shuttle_every_n' => 'every %d min',
    'shuttle_next' => 'Next',
    'shuttle_status' => 'Status',
    'shuttle_in' => '%d min',
    'shuttle_boarding' => 'Boarding',
    'shuttle_ontime' => 'On time',
    'shuttle_late' => '%d min late',
    'menu_heading' => 'Cafeteria this week',
    'dir_heading' => 'Phone directory',
    'dir_filter' => 'Department or extension',
    'dir_ext' => 'Extension',
    'dir_where' => 'Location',
    'dir_hours' => 'Hours',
    'dir_none' => 'No department matches.',
    'queue_heading' => 'Ticket queue',
    'queue_open' => 'Open',
    'queue_closed' => 'Closed',
    'queue_only_open' => 'Open tickets only',
    'scan_reread' => 'Read scan again',
    'scan_reading' => 'Reading block %d of 96',
    'scan_failed' => 'Read failed. %d of 96 blocks are damaged on the source media.',
    'sort' => 'Sort by',
);
