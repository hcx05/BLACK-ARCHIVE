<?php
// Working file of each public case: which desk has it, what happened to it,
// which letters are on file. Dates and codes only - the words for the codes
// are in the content pack ($EVENTS, $LETTERS), so both languages share this.
//
// Nothing before the 2547 migration was carried over, for any case.
// state: active, follow (active, someone has to do something), closed.
declare(strict_types=1);

$CASES = array(
    // carried over from the previous index
    'OCPA-R4-11902' => array('state' => 'closed', 'desk' => 0, 'log' => array('2547-02-11 migrated', '2551-04-02 indexed', '2555-03-20 flagged')),
    'OCPA-R4-11944' => array('state' => 'closed', 'desk' => 0, 'log' => array('2547-02-11 migrated', '2551-04-02 indexed', '2555-03-20 flagged')),
    'OCPA-R4-11887' => array('state' => 'closed', 'desk' => 0, 'log' => array('2547-02-11 migrated', '2547-02-11 reprocessed', '2551-04-02 indexed', '2555-03-20 flagged')),
    'OCPA-R4-12439' => array('state' => 'closed', 'desk' => 0, 'log' => array('2547-02-11 migrated', '2551-04-02 indexed')),
    'OCPA-R4-12210' => array('state' => 'closed', 'desk' => 0, 'log' => array('2547-02-11 migrated', '2551-04-02 indexed')),
    'OCPA-R4-12551' => array('state' => 'closed', 'desk' => 0, 'log' => array('2547-02-11 migrated', '2551-04-02 indexed')),
    'OCPA-R4-12608' => array('state' => 'closed', 'desk' => 0, 'log' => array('2547-02-11 migrated', '2551-04-02 indexed')),
    'OCPA-R4-16577' => array('state' => 'closed', 'desk' => 4, 'log' => array('2547-02-11 migrated', '2551-08-10 review', '2552-05-08 notice18', '2552-08-08 aged')),
    'OCPA-R4-16894' => array('state' => 'closed', 'desk' => 1, 'log' => array('2547-02-11 migrated', '2552-03-27 review', '2552-12-26 notice18', '2553-03-26 aged')),
    'OCPA-R4-17212' => array('state' => 'closed', 'desk' => 3, 'log' => array('2547-02-11 migrated', '2553-11-02 review', '2554-07-30 notice18', '2554-10-30 aged')),
    'OCPA-R4-17306' => array('state' => 'closed', 'desk' => 4, 'log' => array('2547-02-11 migrated', '2549-05-14 address_sent', '2549-06-02 address_new', '2549-06-30 relocated')),
    'OCPA-R4-17488' => array('state' => 'follow', 'desk' => 1, 'log' => array('2547-02-11 migrated', '2554-05-20 review', '2555-01-10 address_sent', '2555-02-14 returned', '2555-02-21 address_sent', '2555-03-11 phone', '2555-03-18 returned')),
    'OCPA-R4-17730' => array('state' => 'follow', 'desk' => 2, 'log' => array('2547-02-11 migrated', '2554-12-04 review', '2555-02-05 guardian_ask', '2555-02-12 guardian_form', '2555-03-19 guardian_back')),
    'OCPA-R4-18204' => array('state' => 'active', 'desk' => 3, 'log' => array('2547-09-15 opened', '2553-07-09 review', '2554-07-10 review', '2554-09-02 school')),
    'OCPA-R4-18290' => array('state' => 'closed', 'desk' => 2, 'log' => array('2547-10-02 opened', '2550-03-17 review', '2551-01-22 guardian_ask', '2551-02-19 reinstated')),
    'OCPA-R4-18366' => array('state' => 'active', 'desk' => 1, 'log' => array('2547-10-27 opened', '2554-02-18 review', '2554-08-30 school', '2555-02-17 review')),
    'OCPA-R4-18642' => array('state' => 'active', 'desk' => 3, 'log' => array('2548-01-12 opened', '2553-09-28 review', '2554-08-30 school', '2554-09-27 review')),
    'OCPA-R4-18811' => array('state' => 'closed', 'desk' => 1, 'log' => array('2548-02-23 opened', '2549-01-07 review', '2549-01-21 duplicate')),
    'OCPA-R4-19027' => array('state' => 'active', 'desk' => 2, 'log' => array('2548-04-08 opened', '2553-05-11 review', '2554-05-10 review', '2554-09-03 school', '2555-01-29 interpreter')),
    'OCPA-R4-19312' => array('state' => 'active', 'desk' => 1, 'log' => array('2548-06-14 opened', '2553-08-02 review', '2554-08-01 review', '2554-09-02 school')),
    'OCPA-R4-19555' => array('state' => 'active', 'desk' => 1, 'log' => array('2548-12-10 opened', '2554-08-20 review', '2554-09-05 school', '2555-03-07 address_sent')),
    'OCPA-R4-20077' => array('state' => 'active', 'desk' => 4, 'log' => array('2550-01-16 opened', '2553-11-09 review', '2554-11-11 review', '2555-02-25 address_sent', '2555-03-10 address_ok')),
    'OCPA-R4-20318' => array('state' => 'active', 'desk' => 3, 'log' => array('2550-07-06 opened', '2553-04-16 review', '2554-04-15 review', '2555-02-03 medical')),
    'OCPA-R4-20744' => array('state' => 'active', 'desk' => 2, 'log' => array('2551-05-12 opened', '2554-02-04 review', '2555-02-04 review')),
    'OCPA-R4-21163' => array('state' => 'active', 'desk' => 4, 'log' => array('2553-01-19 opened', '2553-10-12 review', '2554-10-11 review', '2555-03-12 medical')),
);

// Attachments to closed cases, kept on paper scans at Case File Intake and not
// shown online: pages the file had, pages still there.
$ATTACHED = array(
    'OCPA-R4-11887' => array(3, 1), 'OCPA-R4-11902' => array(3, 1), 'OCPA-R4-11944' => array(3, 1),
    'OCPA-R4-12210' => array(1, 1), 'OCPA-R4-12551' => array(1, 1), 'OCPA-R4-12608' => array(1, 1),
    'OCPA-R4-12439' => array(2, 2), 'OCPA-R4-16577' => array(1, 1), 'OCPA-R4-16894' => array(1, 1), 'OCPA-R4-17212' => array(1, 1),
    'OCPA-R4-17306' => array(2, 2), 'OCPA-R4-18290' => array(2, 2), 'OCPA-R4-18811' => array(1, 1),
);

// Dates of birth as printed on the file cards.
$BORN = array(
    'OCPA-R4-11902' => '2511-03-02',
    'OCPA-R4-11944' => '2511-05-19',
    'OCPA-R4-11887' => '2511-08-14',
    'OCPA-R4-12439' => '2512-11-17',
    'OCPA-R4-12210' => '2512-01-14',
    'OCPA-R4-12551' => '2513-04-22',
    'OCPA-R4-12608' => '2514-09-03',
    'OCPA-R4-16577' => '2534-08-08',
    'OCPA-R4-16894' => '2535-03-26',
    'OCPA-R4-17212' => '2536-10-30',
    'OCPA-R4-17306' => '2537-06-21',
    'OCPA-R4-17488' => '2538-05-18',
    'OCPA-R4-17730' => '2539-12-02',
    'OCPA-R4-18204' => '2541-07-08',
    'OCPA-R4-18290' => '2542-03-15',
    'OCPA-R4-18366' => '2543-02-17',
    'OCPA-R4-18642' => '2544-09-27',
    'OCPA-R4-18811' => '2545-01-05',
    'OCPA-R4-19027' => '2546-05-11',
    'OCPA-R4-19312' => '2547-07-31',
    'OCPA-R4-19555' => '2548-08-19',
    'OCPA-R4-20077' => '2549-11-09',
    'OCPA-R4-20318' => '2550-04-14',
    'OCPA-R4-20744' => '2551-02-03',
    'OCPA-R4-21163' => '2552-10-12',
);

// Colonies of origin without an administration, and since when (REC-2555-006).
$COLONIES_GONE = array('Madrigal' => 2528, 'Eridanus II' => 2530, 'Emerald Cove' => 2542, 'Skopje' => 2547);

// Open cases the duty desk follows until the reader changes the list.
$FOLLOWED = array('OCPA-R4-17730', 'OCPA-R4-17488', 'OCPA-R4-20077', 'OCPA-R4-21163');

// Events that leave a letter or form on file, and which one.
$LEAVES = array('address_sent' => 'address', 'review' => 'review', 'school' => 'school', 'guardian_form' => 'guardian', 'notice18' => 'notice18');

const EVENT_ICONS = array(
    'flagged' => 'megaphone', 'reprocessed' => 'refresh-cw', 'migrated' => 'archive', 'indexed' => 'folder-search', 'opened' => 'folder-open', 'review' => 'file-check', 'phone' => 'phone',
    'notice18' => 'mail', 'aged' => 'circle-check', 'address_sent' => 'mail', 'address_new' => 'map-pin', 'address_ok' => 'circle-check',
    'returned' => 'mail-warning', 'relocated' => 'send', 'guardian_ask' => 'user-round-pen', 'guardian_form' => 'mail',
    'guardian_back' => 'file-text', 'reinstated' => 'circle-check', 'duplicate' => 'layers', 'school' => 'school',
    'interpreter' => 'message-square', 'medical' => 'id-card',
);
const TEAM_ICONS = array('facilities' => 'wrench', 'systems' => 'monitor-cog', 'hr' => 'users', 'security' => 'shield', 'records' => 'archive', 'medical' => 'activity', 'press' => 'newspaper');
