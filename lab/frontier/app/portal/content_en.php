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
          'status' => 'Case Closed - Aged out of dependent status', 'image' => 'case_anand.png'),
    array('name' => 'Marcus Webb', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-12551',
          'status' => 'Case Closed - Aged out of dependent status', 'image' => 'case_webb.png'),
    array('name' => 'Dana Song', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-12608',
          'status' => 'Case Closed - Aged out of dependent status', 'image' => 'case_song.png'),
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
    array('name' => 'Leif Andersson', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-18642',
          'status' => 'Active - standard dependent case', 'image' => 'case_andersson.png'),
    array('name' => 'Noor Haddad', 'colony' => 'Sedra', 'case_ref' => 'OCPA-R4-20744',
          'status' => 'Active - standard dependent case', 'image' => 'case_haddad.png'),
    array('name' => 'Victor Salinas', 'colony' => 'Concord', 'case_ref' => 'OCPA-R4-18290',
          'status' => 'Case Closed - Guardian reinstated', 'image' => 'case_salinas.png'),
    array('name' => 'Grace Ellery', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-19312',
          'status' => 'Active - standard dependent case', 'image' => 'case_ellery.png'),
    array('name' => 'Emre Yildiz', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-17488',
          'status' => 'Active - address verification overdue', 'image' => 'case_yildiz.png'),
    array('name' => 'Lucia Ferrante', 'colony' => 'Cascade', 'case_ref' => 'OCPA-R4-21163',
          'status' => 'Active - standard dependent case', 'image' => 'case_ferrante.png'),
    array('name' => 'Daniel Achterberg', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-16577',
          'status' => 'Case Closed - Aged out of dependent status', 'image' => 'case_achterberg.png'),
);

$NAV = array(
    'home' => 'Home',
    'notices' => 'Notices',
    'search' => 'Dependent Status Index',
    'ping' => 'Network Diagnostics',
    'notes' => 'Support Tickets',
    'services' => 'Building Services',
);

// Routed but not in the navigation - see index.php.
$UNLISTED = array(
    'upload' => 'Case File Intake',
);

// Measured live (data/status.php). An open ticket named as incident keeps the
// service on degraded until it is closed.
$SERVICES = array(
    array('id' => 'roster', 'name' => 'ROSTER Terminal'),
    array('id' => 'webmail', 'name' => 'Webmail Gateway'),
    array('id' => 'ledger', 'name' => 'LEDGER Sync'),
    array('id' => 'intake', 'name' => 'Case File Intake', 'incident' => 'SUP-3315'),
);

$TIPS = array(
    'Case reference numbers follow OCPA-R{region}-{5 digits}. Bookmark frequent lookups instead of re-searching each time.',
    'Terminal sessions expire after 20 minutes idle. Save case notes before stepping away.',
    'Support Tickets is monitored by Systems on business days only. For urgent access issues, use the Building 2 helpdesk in person.',
    'Scanned intake files over 25MB may time out on upload. Split large case files before submitting.',
);

// pinned: stays on the home page. body: one entry per paragraph.
// photos: press photographs with their captions, the first one leads. featured:
// shown in the large pictures at the top of the home page.
$NOTICES = array(
    array('date' => '2555-03-20', 'from' => 'records', 'ref' => 'REC-2555-012', 'for' => 'Duty desk, Case Services', 'title' => 'Three closed cases: refer all inquiries to Records', 'pinned' => true,
          'body' => array(
              'Letters, calls and internal questions about OCPA-R4-11887, OCPA-R4-11902 and OCPA-R4-11944 are to be referred to Records (ext. 4120). The duty desk is not to answer them, and no ticket is needed.',
              'The attachments to these cases are held at Case File Intake. They are not shown online and are not issued on request.',
              'This notice has been reissued every year since 2547. The text is unchanged.',
          )),
    array('date' => '2555-03-20', 'from' => 'facilities', 'ref' => 'FAC-2555-041', 'for' => 'Building 2, Mail room', 'title' => 'Loading dock camera offline',
          'body' => array(
              'Camera 09 at the loading dock remains out of service. The vendor has attended twice (18 and 19 March) and has requested a replacement unit.',
              'Until further notice, drivers should use the intercom at the dock door. Deliveries are not to be left unattended.',
              'Progress is recorded in ticket SUP-3318.',
          )),
    array('date' => '2555-03-19', 'from' => 'records', 'ref' => 'REC-2555-011', 'for' => 'All staff', 'title' => 'Yearly review of retained files: notices go out from April',
          'body' => array(
              'Notices for this year\'s review of retained files go out in batches from April. Each file goes to the last person who handled it under their own name. This includes staff who have moved or left, and temporary staff.',
              'Most people who get a notice no longer remember the file. That does not matter for the review. Please do not ask someone else to read it for you.',
              'When you log a file, put your own name in the "handled by" box. Entries under a shared login do not count, and we go back to the person before.',
          )),
    array('date' => '2555-03-19', 'from' => 'press', 'ref' => 'PA-2555-012', 'for' => 'All staff', 'title' => 'Regional directors review first-quarter caseload',
          'photos' => array('council' => 'The council room on the top floor of Building 2 during the opening session, 18 March.'),
          'body' => array(
              'Directors of the colonial regions met at Region 4 on 18 March for the first-quarter review. It was the first of these meetings held in Port Calder since 2551.',
              'Region 4 reported a shorter wait for a first reply: nine working days on average, down from thirteen a year ago. Most of the difference comes from the interpreting desk, which has had two more colleagues since the autumn.',
              'The second-quarter review takes place on Tribute in June.',
          )),
    array('date' => '2555-03-18', 'from' => 'systems', 'ref' => 'SYS-2555-027', 'for' => 'All staff', 'title' => 'Scheduled maintenance, Sunday 0200-0400',
          'body' => array(
              'Routine maintenance will be carried out on Sunday 23 March between 0200 and 0400 local time.',
              'Affected: ROSTER Terminal, Webmail Gateway, LEDGER Sync. Services may be unavailable for up to 20 minutes at a time. Telephones are not affected.',
              'Please save open work before leaving on Saturday. No action is required on Monday.',
          )),
    array('date' => '2555-03-17', 'from' => 'systems', 'ref' => 'SYS-2555-026', 'for' => 'All staff', 'title' => 'Switchboard AI Eddystone retires at the end of the month', 'featured' => true,
          'photos' => array('keeper' => 'Building 2, 4th floor. Eddystone is usually at the window.', 'chip' => 'The case for the return of the chip. The plant is from Interpreting.'),
          'body' => array(
              'The Region 4 switchboard is run by the AI Eddystone. Its seven years are up on 31 March and it will be retired as the rules require. Its successor starts on 1 April. Extensions stay the same.',
              'AIs of this kind become unstable after about seven years of work. All of them are retired when the term ends, and it cannot be extended. Eddystone has written its own handover, 412 pages.',
              'If you would like to say goodbye, come to Building 2, 4th floor, on Friday 28 March, 1200 to 1300. It says there is no need for flowers.',
          )),
    array('date' => '2555-03-17', 'from' => 'facilities', 'ref' => 'FAC-2555-040', 'for' => 'Building 3', 'title' => 'Found property, Building 3 stairwell',
          'body' => array(
              'One child\'s glove, left hand, grey, was handed in on 17 March. It can be collected from the Facilities desk, Building 2, until Friday 21 March.',
              'Unclaimed items are transferred to the Security desk and held for ninety days.',
          )),
    array('date' => '2555-03-14', 'from' => 'medical', 'ref' => 'MED-2555-006', 'for' => 'Case Services, switchboard, duty desk', 'title' => 'Donation for cognitive reconstruction: new consent form',
          'photos' => array('consent' => 'The counselling room, Building 3, ground floor.'),
          'body' => array(
              'From 1 April, consent to donate a body for cognitive reconstruction is given on the new form D-4. Donors must be at least eighteen and must sign it themselves while living. Relatives cannot sign for them.',
              'The new form adds clause 7: an AI modelled on the brain of a donor is not a relative, does not carry the name of the donor, and is not available for visits.',
              'Last quarter two callers recognized a voice and asked to stay on the line. If this happens, answer according to clause 7 and offer an appointment in the counselling room, ext. 4700.',
          )),
    array('date' => '2555-03-14', 'from' => 'medical', 'ref' => 'MED-2555-007', 'for' => 'Staff with a grown replacement hand', 'title' => 'Replacement hands: writing class starts in April',
          'body' => array(
              'The writing class for staff with a grown replacement hand starts on 7 April, Mondays and Wednesdays at 1000, Building 3, 1st floor. Ten places per class.',
              'The hand is grown quickly from your own cells, so your body will accept it. It will not know how to do anything your old hand did. Buttons, spoons and handwriting all have to be learned again, which takes about three months. Some people use the other hand in the meantime.',
              'Your yearly signature sample can wait until the class is over. Sign up with the Medical Office, extension 4700.',
          )),
    array('date' => '2555-03-14', 'from' => 'press', 'ref' => 'PA-2555-011', 'for' => 'All staff', 'title' => 'North mast back in service after winter repairs',
          'photos' => array('mast' => 'The mast and the east dish on the first clear morning after the repairs.', 'campus' => 'The site from the survey aircraft. The mast stands at the northern edge of the courtyard.'),
          'body' => array(
              'The north mast returned to service on 13 March. Ice had damaged two of its guy cables in January, and calls to Tribute and Gao have gone through the city exchange since then.',
              'Crews replaced both cables and realigned the east dish. The voice delay to Tribute is back to its usual level.',
              'The access road to the mast stays closed to private vehicles until the end of March.',
          )),
    array('date' => '2555-03-13', 'from' => 'security', 'ref' => 'SEC-2555-011', 'for' => 'All staff', 'title' => 'Use of badges at the Lot C turnstile',
          'body' => array(
              'Spot checks in February recorded 61 instances of more than one person passing the Lot C turnstile on a single badge.',
              'Each person must use their own badge on entry and exit. This includes colleagues known to one another. Staff who have forgotten their badge should report to the Security desk for a day pass.',
              'Checks will continue through April.',
          )),
    array('date' => '2555-03-12', 'from' => 'press', 'ref' => 'PA-2555-010', 'for' => 'All staff, visitors', 'title' => 'Building 2 east steps open again',
          'photos' => array('steps' => 'Shift change on the east steps, the morning they reopened.', 'terrace' => 'The upper terrace. The new ramp starts behind the planter on the right.'),
          'body' => array(
              'The covered steps between Building 2 and the courtyard reopened on 12 March after five weeks of repairs. Frost had loosened the edges of forty treads.',
              'The handrails were renewed on both sides, and a ramp now connects the upper terrace with the lobby.',
              'The temporary path past the mail room is closed.',
          )),
    array('date' => '2555-03-11', 'from' => 'medical', 'ref' => 'MED-2555-005', 'for' => 'Staff discharged from service', 'title' => 'Removal of neural interfaces: second quarter is full',
          'photos' => array('neural' => 'Annual check, medical room, Building 3.'),
          'body' => array(
              'There are no places left in the second quarter for removing the neural interfaces of discharged personnel. The waiting list now runs to July. You can work as usual while you wait.',
              'After an interface is switched off, some people hear noise, or parts of sentences that are not their own. This is normal and mostly stops within three weeks. If it lasts longer, call ext. 4700.',
              'Do not try to take it out yourself, and do not cover it with metal.',
          )),
    array('date' => '2555-03-10', 'from' => 'facilities', 'ref' => 'FAC-2555-035', 'for' => 'Building 4', 'title' => 'Water shutoff, Building 4, Tuesday 0600-0900',
          'body' => array(
              'Water to all floors of Building 4 will be shut off on Tuesday 0600-0900 to replace a valve on the third floor.',
              'Toilets and the kitchen in Building 2 remain available. For follow-up see Support Tickets.',
          )),
    array('date' => '2555-03-10', 'from' => 'press', 'ref' => 'PA-2555-008', 'for' => 'All staff', 'title' => 'Field team completes address visits in the northern valley',
          'photos' => array('valley' => 'The upper valley. The last nine households on the route can only be reached on foot.', 'lake' => 'The lake settlement seen from the south shore, 5 March.'),
          'body' => array(
              'A team of six from Case Services spent 4 to 7 March in the settlements north of Port Calder, where there has been no regular postal round since the autumn.',
              'The team reached 84 of 91 households. Confirmed addresses were entered the same evening. The other seven will be visited in April.',
              'No case is closed or changed because nobody was at home.',
          )),
    array('date' => '2555-03-07', 'from' => 'records', 'ref' => 'REC-2555-009', 'for' => 'Case Services', 'title' => 'Address verification, Gao: letters sent',
          'body' => array(
              'Address verification letters for dependents registered on Gao were sent on 7 March. Replies are due by 21 March.',
              'Case Services should expect a higher number of calls on 4100 during this period. Enter confirmed addresses on the day they are received.',
              'Returned letters are to be recorded in the case and sent once more before any other step is taken.',
          )),
    array('date' => '2555-03-06', 'from' => 'medical', 'ref' => 'MED-2555-004', 'for' => 'Staff who have lived or served in glassed areas', 'title' => 'Glassed areas: lung check added to the annual medical', 'featured' => true,
          'photos' => array('glass' => 'Madrigal, survey of 2554. The road was a main route of the colony.'),
          'body' => array(
              'Staff who have lived or served in a glassed area need a lung check with their annual medical. This includes survey and relocation crews.',
              'Glass dust that has been breathed in does not come out again, and there are usually no symptoms for the first five years. Please book with the medical room by 30 April, ext. 4700.',
              'If you plan to visit your home, see Case Services first. Enter coordinates on the form, not an address. Most addresses can no longer be found.',
          )),
    array('date' => '2555-03-03', 'from' => 'press', 'ref' => 'PA-2555-007', 'for' => 'All staff', 'title' => 'Region 4 marks two years since the ceasefire', 'featured' => true,
          'photos' => array('parade' => 'The parade ground shortly before the minute\'s silence, 3 March.', 'mural' => 'The memorial wall on the upper terrace, where the wreath will stay until the end of the month.'),
          'body' => array(
              'Staff of Region 4 joined the ceremony at the Port Calder parade ground on 3 March, two years after the ceasefire. About nine thousand people attended.',
              'A minute\'s silence was held at 1100. Offices in Buildings 2 to 4 were closed from 1000 to 1300; the Case Services line stayed open throughout.',
              'Two colleagues from Records laid the wreath for Region 4.',
          )),
    array('date' => '2555-02-28', 'from' => 'press', 'ref' => 'PA-2555-006', 'for' => 'All staff', 'title' => 'Spartan exhibition opens in May, guides wanted', 'featured' => true, 'credit' => 'Photos: UNSC press office, Region 4 Public Affairs',
          'photos' => array('bay' => 'The shells before the loan, UNSC armor bay. Ours is the second from the right.', 'armor' => 'Trial setup in the store below Building 3, 27 February.', 'field' => 'One of the battlefield photographs. Place and date were not supplied.'),
          'body' => array(
              '21 May is eight years since the SPARTAN program was made public. The Building 3 main hall will show one armor shell and twelve battlefield photographs for two weeks.',
              'The panel texts come from the UNSC press office. If visitors ask about background, go by the panels: volunteers. Anything else goes to Public Affairs.',
              'If you would like to be a guide, contact Human Resources, ext. 4610.',
          )),
    array('date' => '2555-02-27', 'from' => 'records', 'ref' => 'REC-2555-007', 'for' => 'Case Services, Records', 'title' => 'Adding documents to an existing case', 'pinned' => true,
          'body' => array(
              'Reminder: Case File Intake is the only channel for adding or amending documentation on an existing case. Records cannot act on paperwork received any other way.',
              'Sets have been arriving with pages missing, so please count them before scanning. Attachments to a closed case: one page if the dependent aged out or the file was a duplicate, two if the family relocated or a guardian was reinstated, two for a death (closure letter, certificate of the local physician). Incomplete sets go back to the sender.',
          )),
    array('date' => '2555-02-26', 'from' => 'records', 'ref' => 'REC-2555-006', 'for' => 'Case Services, duty desk', 'title' => 'Cases from colonies that no longer exist',
          'body' => array(
              'The colony in the index is the colony of origin, not the current address. These colonies no longer have an administration, and the entry stays as it is: Madrigal (since 2528), Eridanus II (since 2530), Emerald Cove (since 2542), Skopje (since 2547).',
              'No medical files, physician registers or cemetery records were brought out. If someone asks for a medical file, for the physician who signed, or for a grave to be opened, reply that the originals no longer exist.',
              'The resettlement office of each colony keeps in touch with its former residents.',
          )),
    array('date' => '2555-02-26', 'from' => 'press', 'ref' => 'PA-2555-005', 'for' => 'All staff', 'title' => 'Quarterly all-hands: parking, heating, terminals',
          'photos' => array('hall' => 'The main hall of Building 3 before the start, 25 February.'),
          'body' => array(
              'About three hundred colleagues came to the all-hands in the main hall of Building 3 on 25 February.',
              'Parking, the heating in Building 4 and the age of the terminals took up most of the question time. Facilities expects to finish work on Lot C in early March. There is no date for new terminals.',
              'The next all-hands is planned for 27 May.',
          )),
    array('date' => '2555-02-24', 'from' => 'records', 'ref' => 'REC-2555-005', 'for' => 'Case Services', 'title' => 'Cryo travel: how to count a dependent\'s age',
          'body' => array(
              'Time spent in a cryo pod does not count towards age. Dependent status goes by the years a person has actually grown, not by date of birth. Leave the date of birth as it was registered.',
              'The index closes cases by date of birth. Last year it closed two by mistake, and both have been reopened. One of the two was born in 2519. The ship was missing for twenty-one years before it was found, and the dependent is now fifteen.',
              'If the date of birth and the age do not match, check for a travel record first, then pass the case to Records, extension 4120.',
          )),
    array('date' => '2555-02-20', 'from' => 'press', 'ref' => 'PA-2555-004', 'for' => 'All staff', 'title' => 'Courtyard pool filled again',
          'photos' => array('court' => 'The courtyard on 20 February, looking towards Building 4.'),
          'body' => array(
              'The courtyard pool has been refilled. It was drained in December after frost cracked the basin.',
              'The statue was cleaned at the same time.',
              'Please do not throw coins into the water. The pump had to be opened three times last year.',
          )),
    array('date' => '2555-02-19', 'from' => 'hr', 'ref' => 'HR-2555-012', 'for' => 'Case Services, duty desk', 'title' => 'Spartan personnel: "killed in action" is not used', 'featured' => true,
          'photos' => array('wall' => 'The north memorial wall. The lettering will be finished in April.'),
          'body' => array(
              '"Killed in action" is not used for Spartans. Enter "missing" or "wounded" as the status. Forms with any other entry are returned.',
              'If relatives or the press ask where someone is, the answer is: still on duty.',
              'For this reason the north memorial wall carries no names of Spartans. The blank section at the end stays reserved.',
          )),
    array('date' => '2555-02-18', 'from' => 'press', 'ref' => 'PA-2555-003', 'for' => 'Staff travelling to Sedra', 'title' => 'Weekly connection to Sedra resumes',
          'photos' => array('airfield' => 'Boarding for the first flight at the spaceport, 17 February.', 'hangar' => 'The Sedra Colonial Guard crew during loading.'),
          'body' => array(
              'The weekly connection to Sedra resumed on 17 February. It leaves the spaceport on Mondays at 2140.',
              'The Sedra Colonial Guard flies the first leg, up to the orbital station. Seats are booked through Travel and claims, extension 4618.',
              'Case documents still travel by courier and may not be carried in hand luggage.',
          )),
    array('date' => '2555-02-12', 'from' => 'press', 'ref' => 'PA-2555-002', 'for' => 'All staff', 'title' => 'Green shuttle runs to the waterfront at weekends',
          'photos' => array('city' => 'Port Calder and the ferry channel from the observation deck.'),
          'body' => array(
              'Since 8 February the Green shuttle has continued from Port Calder centre to the waterfront on Saturdays and Sundays. The extra leg takes fourteen minutes.',
              'The stop is next to the ferry pier, below the observation deck. A staff badge is valid as a ticket.',
              'Weekday times are listed under Building Services.',
          )),
);

// Older than twelve months and kept by the section that issued them.
$PAST_NOTICES = array(
    array('date' => '2553-06-03', 'from' => 'hr', 'ref' => 'HR-2553-031', 'for' => 'All staff', 'title' => 'Friday 1100: minute of silence',
          'body' => array(
              'Region 4 will observe a minute\'s silence on Friday at 1100 local, with the other regional offices. Phones will be off for that minute.',
              'Staff who would rather be elsewhere that morning do not need to give a reason.',
          )),
    array('date' => '2548-07-15', 'from' => 'facilities', 'ref' => 'FAC-2548-052', 'for' => 'All staff', 'title' => 'Lot C resurfacing, phase one',
          'body' => array(
              'Resurfacing of Lot C begins on Monday 22 July and is expected to take two weeks.',
              'Permit holders may use Lots A and B during this time. Vehicles left in Lot C after 0600 on Monday will be moved.',
              'Phase two will be announced separately.',
          )),
    array('date' => '2547-05-21', 'from' => 'hr', 'ref' => 'HR-2547-026', 'for' => 'All staff', 'title' => 'Today 1200: broadcast in the lobby',
          'body' => array(
              'The UNSC will make the name of a program public at noon today. The lobby screens will carry it and everyone is welcome.',
              'Most of us have seen the people in armor on the news. From today we may call them Spartans.',
              'If visitors ask about their background, the press sheet says volunteers.',
          )),
    array('date' => '2547-03-20', 'from' => 'records', 'ref' => 'REC-2547-011', 'for' => 'Duty desk, Case Services', 'title' => 'Three closed cases: refer all inquiries to Records',
          'body' => array(
              'Letters, calls and internal questions about OCPA-R4-11887, OCPA-R4-11902 and OCPA-R4-11944 are to be referred to Records (ext. 4120). The duty desk is not to answer them, and no ticket is needed.',
              'The attachments to these cases are held at Case File Intake. They are not shown online and are not issued on request.',
              'This notice will be reissued every year.',
          )),
    array('date' => '2547-02-18', 'from' => 'facilities', 'ref' => 'FAC-2547-014', 'for' => 'Building 4', 'title' => 'Building 4 water shutoff, Tuesday 0600-0900',
          'body' => array(
              'Maintenance is replacing a valve on the third floor. There will be no water in Building 4, including the break room and both restrooms, from 0600 to about 0900.',
              'Building 2 is not affected if you need to go there.',
          )),
    array('date' => '2547-02-10', 'from' => 'records', 'ref' => 'REC-2547-006', 'for' => 'All staff', 'title' => 'Old reference numbers on closed cases',
          'body' => array(
              'The Dependent Status Index still shows some reference numbers left over from the old SPINDLE migration.',
              'If a closed case cites a reference that does not resolve to anything in the current system, that is expected and needs no ticket.',
          )),
    array('date' => '2547-02-09', 'from' => 'systems', 'ref' => 'SYS-2547-009', 'for' => 'All staff', 'title' => 'SPINDLE powers down on the afternoon of 11 February, final notice',
          'body' => array(
              'The SPINDLE hardware will be powered down for good on the afternoon of 11 February. Case records are carried over to the new index that day. Their earlier history is not.',
              'Nothing on the old system can be read after that. Sections that still need to check or take something from it should finish before then.',
              'This is the third and last notice.',
          )),
    array('date' => '2547-02-08', 'from' => 'systems', 'ref' => 'SYS-2547-008', 'for' => 'All staff', 'title' => 'Scheduled patch window: terminals restart tonight',
          'body' => array(
              'ROSTER and Webmail will restart automatically between 0100 and 0200 tonight for routine security patches. Save your work before the end of the day.',
              'No action is needed if you are not logged in overnight.',
          )),
    array('date' => '2547-01-30', 'from' => 'security', 'ref' => 'SEC-2547-004', 'for' => 'Building 4', 'title' => 'Building 4 badges: contractor access suspended',
          'body' => array(
              'Contractor badge access to Building 4 is suspended until the annual access review is finished. Regular staff badges are not affected.',
              'Contractors who need to be on the floor in the meantime should be escorted and signed in at the front desk.',
          )),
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
    array('line' => 'green', 'route' => 'Green', 'to' => 'Port Calder centre', 'bay' => '3', 'every' => 30, 'offset' => 12, 'late' => 6),
    array('line' => 'grey', 'route' => 'Grey', 'to' => 'Spaceport, staff gate', 'bay' => '4', 'every' => 60, 'offset' => 41, 'late' => 0),
    array('line' => 'amber', 'route' => 'Amber', 'to' => 'Residential blocks 7 to 12', 'bay' => '1', 'every' => 45, 'offset' => 33, 'late' => 0),
);

$MENU = array(
    'Monday' => array('Lentil soup', 'Pasta bake', 'Grilled moa and rice'),
    'Tuesday' => array('Tomato soup', 'Bean chilli', 'Fish pie'),
    'Wednesday' => array('Leek and potato soup', 'Noodles with greens', 'Moa stew'),
    'Thursday' => array('Soup only, kitchen closes 1100', 'Cold sandwiches'),
    'Friday' => array('Mushroom soup', 'Curry, mild', 'Curry, not mild', 'Moa hash'),
);

$DIRECTORY = array(
    array('name' => 'Switchboard', 'ext' => '4000', 'where' => 'Building 2, 4th floor', 'hours' => '24 h', 'about' => 'Outside calls, extensions'),
    array('name' => 'Duty desk', 'ext' => '4110', 'where' => 'Building 4, 1st floor', 'hours' => '24 h', 'about' => 'Urgent matters after hours'),
    array('name' => 'Case Services', 'ext' => '4100', 'where' => 'Building 4, 1st floor', 'hours' => '0730-1800', 'about' => 'Enquiries, addresses, change of guardian'),
    array('name' => 'Case Services, desk 1', 'ext' => '4101', 'where' => 'Building 4, 1st floor', 'hours' => '0800-1700'),
    array('name' => 'Case Services, desk 2', 'ext' => '4102', 'where' => 'Building 4, 1st floor', 'hours' => '0800-1700'),
    array('name' => 'Case Services, desk 3', 'ext' => '4103', 'where' => 'Building 4, 1st floor', 'hours' => '0800-1700'),
    array('name' => 'Case Services, desk 4', 'ext' => '4104', 'where' => 'Building 4, 1st floor', 'hours' => '0800-1700'),
    array('name' => 'Records', 'ext' => '4120', 'where' => 'Building 4, 2nd floor', 'hours' => '0800-1700', 'about' => 'Index, filing'),
    array('name' => 'Records Compliance', 'ext' => '4128', 'where' => 'Building 4, 2nd floor', 'hours' => '0800-1600'),
    array('name' => 'Property Room (closed cases)', 'ext' => '4126', 'where' => 'Building 3, ground floor', 'hours' => '0900-1500'),
    array('name' => 'Systems', 'ext' => '4300', 'where' => 'Building 4, basement', 'hours' => '0800-1700', 'about' => 'Accounts, network'),
    array('name' => 'Helpdesk', 'ext' => '4301', 'where' => 'Building 2, ground floor', 'hours' => '0700-1900', 'about' => 'Terminals and printers, call here first'),
    array('name' => 'Facilities', 'ext' => '4400', 'where' => 'Building 2, ground floor', 'hours' => '0600-1800', 'about' => 'Buildings, parking, cameras'),
    array('name' => 'Security desk', 'ext' => '4500', 'where' => 'Building 2, front lobby', 'hours' => '24 h'),
    array('name' => 'Human Resources', 'ext' => '4610', 'where' => 'Building 3, 2nd floor', 'hours' => '0830-1630'),
    array('name' => 'Payroll', 'ext' => '4615', 'where' => 'Building 3, 2nd floor', 'hours' => '0900-1500'),
    array('name' => 'Travel and claims', 'ext' => '4618', 'where' => 'Building 3, 2nd floor', 'hours' => '0900-1200'),
    array('name' => 'Mail room', 'ext' => '4440', 'where' => 'Building 2, basement', 'hours' => '0700-1500'),
    array('name' => 'Cafeteria', 'ext' => '4450', 'where' => 'Building 2, 1st floor', 'hours' => '0630-1430'),
    array('name' => 'Medical room', 'ext' => '4700', 'where' => 'Building 3, ground floor', 'hours' => '0800-1700', 'about' => 'Check-ups, neural interfaces, counselling'),
    array('name' => 'Interpreting', 'ext' => '4180', 'where' => 'Building 4, 1st floor', 'hours' => '0900-1700'),
);

// The first one speaks for the region; the others lead to their desk.
$LEADERS = array(
    array('photo' => 'director', 'role' => 'Regional Director', 'text' => 'Region 4, Office of Colonial Population Affairs'),
    array('photo' => 'cases', 'role' => 'Head of Case Services', 'text' => 'Enquiries, address checks, interpreting', 'ext' => '4100'),
    array('photo' => 'records', 'role' => 'Head of Records', 'text' => 'Index, filing, disclosure', 'ext' => '4120'),
    array('photo' => 'facilities', 'role' => 'Head of Facilities', 'text' => 'Buildings, parking, mail room', 'ext' => '4400'),
);

$BUILDINGS = array(
    array('photo' => 'terrace', 'name' => 'Building 2', 'text' => 'Front lobby, helpdesk and cafeteria', 'ext' => array('4301', '4500', '4450', '4440')),
    array('photo' => 'mural', 'name' => 'Building 3', 'text' => 'Main hall, staff matters and medical room', 'ext' => array('4610', '4615', '4618', '4700')),
    array('photo' => 'campus', 'name' => 'Building 4', 'text' => 'Case Services and Records', 'ext' => array('4100', '4120', '4180', '4300')),
);

$TICKETS = array(
    array('id' => 'SUP-3318', 'date' => '2555-03-18', 'state' => 'open', 'team' => 'facilities', 'priority' => 'high', 'title' => 'Loading dock camera: no signal', 'log' => array(
        array('when' => '03-18 06:12', 'who' => 'dock', 'text' => 'Picture lost at about 0540. Power light is on.'),
        array('when' => '03-18 09:30', 'who' => 'facilities', 'text' => 'Vendor informed. First visit booked for today.'),
        array('when' => '03-19 15:05', 'who' => 'facilities', 'text' => 'Cable replaced, no change. Vendor requests replacement unit.'),
    )),
    array('id' => 'SUP-3317', 'date' => '2555-03-18', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => 'Second monitor, desk 12', 'log' => array(
        array('when' => '03-18 08:44', 'who' => 'cases', 'text' => 'Requesting a second monitor. Approved by head of section.'),
        array('when' => '03-18 14:20', 'who' => 'systems', 'text' => 'Delivered and connected.'),
    )),
    array('id' => 'SUP-3316', 'date' => '2555-03-17', 'state' => 'closed', 'team' => 'systems', 'priority' => 'low', 'title' => 'REC-2555-012 reissue on Thursday, trial run', 'log' => array(
        array('when' => '03-17 14:20', 'who' => 'systems', 'text' => 'Result of the trial run: 1 notice, 4 cases to flag, 3 done, 1 not found.'),
        array('when' => '03-17 15:05', 'who' => 'records', 'text' => 'Same as last year. Go ahead.'),
    )),
    array('id' => 'SUP-3315', 'date' => '2555-03-17', 'state' => 'open', 'team' => 'systems', 'priority' => 'normal', 'title' => 'Intake scanner jams on wide-format paper', 'log' => array(
        array('when' => '03-17 10:02', 'who' => 'records', 'text' => 'Third time this week. Tray sensor then reports empty.'),
        array('when' => '03-17 11:40', 'who' => 'systems', 'text' => 'Rollers ordered, delivery 24 March. Trim to standard width until then.'),
    )),
    array('id' => 'SUP-3313', 'date' => '2555-03-17', 'state' => 'closed', 'team' => 'systems', 'priority' => 'low', 'title' => 'Duplicate of SUP-3301', 'log' => array(
        array('when' => '03-17 08:51', 'who' => 'cases', 'text' => 'Index slow again this morning.'),
        array('when' => '03-17 09:15', 'who' => 'systems', 'text' => 'Merged with SUP-3301.'),
    )),
    array('id' => 'SUP-3309', 'date' => '2555-03-14', 'state' => 'open', 'team' => 'facilities', 'priority' => 'normal', 'title' => 'Building 4, 3rd floor: no cold water', 'log' => array(
        array('when' => '03-14 08:20', 'who' => 'hr', 'text' => 'Both taps run hot since the shutoff on Tuesday.'),
        array('when' => '03-14 13:10', 'who' => 'facilities', 'text' => 'Valve fitted the wrong way round. Plumber booked for 24 March.'),
    )),
    array('id' => 'SUP-3306', 'date' => '2555-03-13', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => 'Case File Intake is not in the menu', 'log' => array(
        array('when' => '03-13 10:15', 'who' => 'cases', 'text' => 'The notice says documents can only be added through Case File Intake, but there is no such entry in the menu.'),
        array('when' => '03-13 11:02', 'who' => 'systems', 'text' => 'It came off the menu after SEC-1188. The page is still there. It was renamed, but the address still has the old name, Upload. Records open it from an old bookmark.'),
    )),
    array('id' => 'SUP-3301', 'date' => '2555-03-12', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => 'Index search slow on Monday mornings', 'log' => array(
        array('when' => '03-12 08:58', 'who' => 'cases', 'text' => 'Eight to nine seconds per search before 0900.'),
        array('when' => '03-17 09:15', 'who' => 'systems', 'text' => 'Weekend backup overran. Moved to Saturday.'),
    )),
    array('id' => 'SUP-3297', 'date' => '2555-03-11', 'state' => 'closed', 'team' => 'facilities', 'priority' => 'low', 'title' => 'Chair in conference room 2B', 'log' => array(
        array('when' => '03-11 09:30', 'who' => 'cases', 'text' => 'Sinks slowly during meetings.'),
        array('when' => '03-12 10:00', 'who' => 'facilities', 'text' => 'Replaced. Please do not move the old one back in.'),
    )),
    array('id' => 'SUP-3290', 'date' => '2555-03-07', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => 'Booking calendar shows Tribute time', 'log' => array(
        array('when' => '03-07 09:12', 'who' => 'hr', 'text' => 'All-hands is shown at 0300.'),
        array('when' => '03-07 16:35', 'who' => 'systems', 'text' => 'Region setting was reset by the update. Corrected for all users.'),
    )),
    array('id' => 'SUP-3284', 'date' => '2555-03-05', 'state' => 'closed', 'team' => 'security', 'priority' => 'high', 'title' => 'Lot C gate opens without a badge', 'log' => array(
        array('when' => '03-05 07:05', 'who' => 'security', 'text' => 'Gate opens for any movement, including a delivery drone.'),
        array('when' => '03-05 11:50', 'who' => 'facilities', 'text' => 'Sensor re-aimed after resurfacing.'),
    )),
    array('id' => 'SUP-3279', 'date' => '2555-03-03', 'state' => 'closed', 'team' => 'facilities', 'priority' => 'low', 'title' => 'Coffee machine, 4th floor: descale light', 'log' => array(
        array('when' => '03-03 08:15', 'who' => 'hr', 'text' => 'Light on since January.'),
        array('when' => '03-04 10:20', 'who' => 'facilities', 'text' => 'Descaled.'),
    )),
    array('id' => 'SUP-3271', 'date' => '2555-02-28', 'state' => 'closed', 'team' => 'systems', 'priority' => 'high', 'title' => 'Intake shows a blank page after sending', 'log' => array(
        array('when' => '02-28 08:36', 'who' => 'records', 'text' => 'Since last night\'s update, sending a scan only gives a blank page.'),
        array('when' => '02-28 10:20', 'who' => 'systems', 'text' => 'The old intake program is a .phar file, and the update removed the setting that lets the web server run .phar. Put back. That setting has to stay until the program is replaced.'),
    )),
    array('id' => 'SUP-3266', 'date' => '2555-02-26', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => '2nd floor printer: output too light', 'log' => array(
        array('when' => '02-26 10:41', 'who' => 'records', 'text' => 'All pages print light grey. The login card for our new starter reads B4-4120- and then eight characters too faint to read.'),
        array('when' => '02-27 09:05', 'who' => 'systems', 'text' => 'Replacement printer approved, ships in March. The login card has been reprinted and sent.'),
    )),
    array('id' => 'SUP-3251', 'date' => '2555-02-20', 'state' => 'closed', 'team' => 'security', 'priority' => 'normal', 'title' => 'Badge reader, east stairwell', 'log' => array(
        array('when' => '02-20 07:48', 'who' => 'security', 'text' => 'Accepts and refuses the same badge.'),
        array('when' => '02-21 15:30', 'who' => 'systems', 'text' => 'Firmware updated.'),
    )),
);

// Words for the event codes in data/cases.php.
$EVENTS = array(
    'flagged' => 'Marked under REC-2555-012, inquiries go to Records',
    'reprocessed' => 'Processed again after the migration, external account',
    'migrated' => 'Record imported from the previous index',
    'indexed' => 'Index entry checked, no change',
    'opened' => 'Case opened',
    'review' => 'Annual review, no change',
    'phone' => 'Guardian called, no answer',
    'notice18' => 'Notice of end of dependent status sent',
    'aged' => 'Dependent status ended, case closed',
    'address_sent' => 'Address verification letter sent',
    'address_new' => 'New address received, off-colony',
    'address_ok' => 'Address confirmed by guardian',
    'returned' => 'Letter returned, addressee not found',
    'relocated' => 'File sent to receiving colony, case closed',
    'guardian_ask' => 'Guardian change requested',
    'guardian_form' => 'Guardian change form sent',
    'guardian_back' => 'Guardian change form received, waiting for check',
    'reinstated' => 'Guardian reinstated, case closed',
    'duplicate' => 'Duplicate of a Region 2 file, case closed',
    'school' => 'School enrolment confirmed',
    'interpreter' => 'Interpreter requested for next call',
    'medical' => 'Medical card renewed',
);

// Letters and forms on file: name and text.
$LETTERS = array(
    'attachments' => array('name' => 'Attachment index card', 'text' => <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Case File Intake

ATTACHMENT INDEX CARD                 Form R-7

Case:  {ref}
Name:  {name}

Pages attached    {pages}
Pages held        {kept}

Host              roster
Location          /var/backups/roster/intake/
Online viewing    not available (SEC-1188)
TEXT),
    'address' => array('name' => 'Address verification letter', 'text' => <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Case Services

Date:       {date}
Reference:  {ref}
Subject:    Address verification

To the guardian of {name},

Our records show the dependent named above as resident on {colony}. We are required to confirm this address at regular intervals.

If the address on the envelope is correct, sign the slip below and return it within fourteen days. If it is not correct, write the new address on the reverse.

If we receive no reply we will write to you once more. Support payments are not affected during this time.

Case Services, extension 4100
This letter was produced automatically and is valid without a signature.
TEXT),
    'review' => array('name' => 'Annual review sheet', 'text' => <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Records

ANNUAL REVIEW SHEET                      Form R-3

Case:       {ref}
Name:       {name}
Colony:     {colony}
Date:       {date}

  [x] Identity details unchanged
  [x] Guardian unchanged
  [x] Address on file
  [ ] Documents missing
  [ ] Referred to another section

Result:     No change. Next review in twelve months.
TEXT),
    'school' => array('name' => 'School enrolment confirmation', 'text' => <<<'TEXT'
CONFIRMATION OF ENROLMENT                Form E-2

This is to confirm that the pupil named below is enrolled for the school year 2554/55.

Pupil:      {name}
Case:       {ref}
Colony:     {colony}
Received:   {date}

Attendance in the previous year: regular.

Stamp of the school office. No signature required.
TEXT),
    'guardian' => array('name' => 'Guardian change form, cover letter', 'text' => <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Case Services

Date:       {date}
Reference:  {ref}
Subject:    Change of guardian

Enclosed is form G-1 for the dependent {name}, {colony}.

The form must be signed by the present guardian and by the new guardian. Attach a copy of both identity cards.

Please note that a change takes effect on the first day of the month after the form has been checked, not on the day it is signed.

Case Services, extension 4100
TEXT),
    'notice18' => array('name' => 'Notice of end of dependent status', 'text' => <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Case Services

Date:       {date}
Reference:  {ref}
Subject:    End of dependent status

Dear {name},

Your dependent status ends on your eighteenth birthday. Your case will be closed on that day. You do not need to do anything.

Your medical card stays valid for a further ninety days. Please apply for your own card with the colonial administration of {colony} in good time.

Case Services, extension 4100
TEXT),
);

// Letters on file for a single case, newest first: name, date, text, scan.
$CASE_FILES = array(
    'OCPA-R4-11902' => array(
        array('Reply (copy)', '2547-01-09', <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Records   2547-01-09

To: Eridanus II Resettlement Office
Subject: Your ERO-47-0021

This case is closed. The matter raised is a known migration artifact and this office has nothing further to add.

Records

COPY
TEXT, 'en-11902-out.webp'),
        array('Inquiry', '2547-01-08', <<<'TEXT'
ERIDANUS II RESETTLEMENT OFFICE
2547-01-06   Ref. ERO-47-0021

To: Records, OCPA Region 4
Subject: Case OCPA-R4-11902

Following up for a former resident. She writes to you every year. All she wants is a card her child made that November, when he had just fallen ill. She says she has never had an answer.

Our files went with the colony and we only have the closure letter. Is the card still there, or who would know?

V. Dumont

RECEIVED / 2547-01-08 / OCPA REGION 4
TEXT, 'en-11902-in.webp'),
    ),
    'OCPA-R4-11944' => array(
        array('Reply (copy)', '2547-01-15', <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Records   2547-01-15

To: Madrigal Resettlement Office
Subject: Your MRO-47-0038

This case is closed. The matter raised is a known migration artifact and this office has nothing further to add.

Records

COPY
TEXT, 'en-11944-out.webp'),
        array('Inquiry', '2547-01-14', <<<'TEXT'
MADRIGAL RESETTLEMENT OFFICE
2547-01-12   Ref. MRO-47-0038

To: Records, OCPA Region 4
Subject: Case OCPA-R4-11944, second inquiry

The family wrote last month. They ask what her father always asked. She was well until that October. Which doctor came to the house, and why did she draw a house with her right hand that day? She was left-handed all her life.

The colony is gone and we cannot check, so we are passing it on.

J. Brandt

RECEIVED / 2547-01-14 / OCPA REGION 4
TEXT, 'en-11944-in.webp'),
    ),
    'OCPA-R4-11887' => array(
        array('Reply (copy)', '2554-09-30', <<<'TEXT'
OFFICE OF COLONIAL POPULATION AFFAIRS
Region 4, Records   2554-09-30

To: Skopje Resettlement Office
Subject: Your SRO-54-1183

List checked. 411 names are correct.

For no. 287 please call extension 4120.

Records

COPY
TEXT, 'en-11887-out.webp'),
        array('Inquiry', '2554-09-16', <<<'TEXT'
SKOPJE RESETTLEMENT OFFICE
2554-09-12   Ref. SRO-54-1183

To: Records, OCPA Region 4
Subject: Memorial wall, check of names, batch 3

Enclosed is a list of 412 names. Please check the spelling and reply by 31 October.

No. 287, Dominic Farrow (OCPA-R4-11887): no family found. Four people from his kindergarten have called separately and all ask for "Dom". We can only use the registered name. Please confirm the spelling.

T. Radcliffe

RECEIVED / 2554-09-16 / OCPA REGION 4
TEXT, 'en-11887-in.webp'),
    ),
);

// Left by the previous shift, at the top of the home page.
$HANDOVER = array(
    array('when' => 'Yesterday 16:10', 'text' => 'Guardian change form for Clara Nilsen is in. Not checked yet.', 'ref' => 'OCPA-R4-17730', 'href' => '?page=search&case=OCPA-R4-17730'),
    array('when' => '22:10', 'text' => 'Loading dock camera still has no picture, waiting for the new unit. Security walked the dock tonight.', 'ref' => 'SUP-3318', 'href' => '?page=notes#SUP-3318'),
    array('when' => '06:30', 'text' => 'Second letter to Emre Yildiz came back. Please try the guardian by phone again during the day.', 'ref' => 'OCPA-R4-17488', 'href' => '?page=search&case=OCPA-R4-17488'),
    array('when' => '07:20', 'text' => 'Records sent their notice round again, same one as last year. Calls about 11887, 11902 and 11944 go to ext. 4120, no ticket.', 'ref' => 'REC-2555-012', 'href' => '?page=notices&n=REC-2555-012'),
);

$ALERTS = array(
    array('icon' => 'megaphone', 'href' => '?page=notices&n=REC-2555-012', 'when' => 'Today 07:20', 'title' => 'Three closed cases: refer all inquiries to Records', 'text' => 'REC-2555-012, reissued every year'),
    array('icon' => 'user-round-pen', 'href' => '?page=search&case=OCPA-R4-17730', 'when' => 'Yesterday 16:10', 'title' => 'Clara Nilsen: form received', 'text' => 'Guardian change, waiting for check'),
    array('icon' => 'ticket', 'href' => '?page=notes#SUP-3318', 'when' => 'Yesterday 15:05', 'title' => 'SUP-3318 updated', 'text' => 'Loading dock camera: no signal'),
    array('icon' => 'mail-warning', 'href' => '?page=search&case=OCPA-R4-17488', 'when' => '18 March', 'title' => 'Emre Yildiz: letter returned', 'text' => 'Second time, call the guardian'),
    array('icon' => 'megaphone', 'href' => '?page=notices&n=SYS-2555-027', 'when' => '18 March', 'title' => 'Maintenance on Sunday, 0200-0400', 'text' => 'ROSTER, Webmail, LEDGER Sync'),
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
    'status_down' => 'Offline',
    'status_unknown' => 'No data',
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
    'handover_heading' => 'Shift handover',
    'handover_from' => 'Night duty desk, Sorensen, 2555-03-20 07:30',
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
    'ping_intro' => 'Legacy tool left over from the ROSTER migration. Since the last security review it takes a plain hostname or address and nothing else. Reach out to Systems if it misbehaves.',
    'ping_submit' => 'Ping',
    'ping_invalid' => 'Invalid hostname or IP.',

    // notes
    'notes_link_welcome' => 'Onboarding Note (T. Reyes)',
    'notes_link_todo' => 'Open Items — Systems',
    'notes_link_accounts' => 'Account Rotation Status (T. Reyes)',
    'notes_reyes_name' => 'T. Reyes',
    'notes_reyes_dept' => 'Systems · ROSTER / LEDGER',
    'notes_not_found' => 'File not found.',

    'page_not_found' => 'There is no page at this address.',

    // live parts
    'field_name_dept' => 'Department',
    'topclock' => 'Station time',
    'nf_all' => 'All',
    'nf_facilities' => 'Facilities',
    'nf_systems' => 'Systems',
    'nf_hr' => 'HR',
    'nf_security' => 'Security',
    'nf_records' => 'Records',
    'nf_medical' => 'Medical room',
    'notice_filter' => 'Show notices from',
    'pause_motion' => 'Pause motion',
    'play_motion' => 'Resume motion',
    'map_heading' => 'Cases by colony',
    'map_help' => 'Select a colony to list its cases. Drag to turn the chart. Positions are schematic.',
    'map_case' => 'case',
    'map_cases' => 'cases',
    'browse' => 'Browse by colony',
    'latency' => 'Response time, last three minutes',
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
    'scan_result' => '%d of 96 blocks of the photo are damaged and cannot be restored. The printed text is readable: date of birth %s.',
    'sort' => 'Sort by',

    // shell, home, case file, tickets
    'side_label' => 'Navigation',
    'side_toggle' => 'Show or hide the sidebar',
    'side_cases' => 'Cases',
    'side_followed' => 'Followed cases',
    'side_recent' => 'Recently opened',
    'side_recent_none' => 'Nothing opened yet',
    'side_updated' => 'Updated',
    'top_search' => 'Search cases',
    'alerts' => 'Notifications',
    'alerts_read' => 'Mark all as read',
    'alerts_new' => 'new',
    'account' => 'Account',
    'account_name' => 'Duty desk',
    'account_id' => 'duty-terminal-04',
    'account_note' => 'Shared terminal. It is signed in with the desk badge and stays signed in.',
    'density' => 'Compact lists',
    'good_morning' => 'Good morning',
    'good_afternoon' => 'Good afternoon',
    'good_evening' => 'Good evening',
    'weather' => 'Port Calder, 4 °C, snow after 1700',
    'q_index' => 'Search the index',
    'q_ticket' => 'New ticket',
    'q_shuttles' => 'Shuttle times',
    'q_directory' => 'Phone directory',
    'stat_listed' => 'Cases in the public index',
    'stat_active' => 'Active',
    'stat_follow' => 'Waiting for a reply',
    'stat_tickets' => 'Open tickets',
    'notices_all' => 'All notices',
    'pinned' => 'Pinned',
    'notice_ref' => 'Reference',
    'notice_for' => 'For',
    'notice_from' => 'Issued by',
    'notice_date' => 'Date',
    'notice_newer' => 'Newer',
    'notice_older' => 'Older',
    'notice_foot' => 'Questions about this notice go to the issuing section, not to the helpdesk.',
    // home, press
    'nf_press' => 'Public Affairs',
    'hero_label' => 'Highlights',
    'slide' => 'slide',
    'slide_of' => '%d of %d',
    'previous' => 'Previous',
    'next' => 'Next',
    'read_more' => 'Read more',
    'news_heading' => 'News',
    'leaders_heading' => 'Regional leadership',
    'leader_quote' => 'Behind every line in the index is somebody who is waiting for a letter. Our work is to make sure that it is sent, and that it is right.',
    'leader_link' => 'First-quarter review',
    'extension' => 'Extension %s',
    'buildings_heading' => 'Where to find us',
    'photo_credit' => 'Photo: Public Affairs, Region 4',
    'photo_enlarge' => 'Enlarge photo',
    'foot_label' => 'Site map',
    'foot_services' => 'On site',
    'next_shuttles' => 'Next shuttles',
    'today_menu' => 'Cafeteria today',
    'follow' => 'Follow',
    'following' => 'Following',
    'copy' => 'Copy reference',
    'copied' => 'Copied',
    'case_details' => 'Details',
    'colony_gone' => 'No administration since %d',
    'case_desk' => 'Handled by',
    'case_desk_n' => 'Case Services, desk %d',
    'case_desk_0' => 'Records, closed files',
    'case_changed' => 'Last change',
    'case_ext' => 'Extension',
    'case_history' => 'History',
    'case_history_note' => 'Entries from before the 2547 migration were not carried over.',
    'case_letters' => 'Letters and forms',
    'case_letters_none' => 'Nothing digitised for this case.',
    'ticket_new' => 'New ticket',
    'ticket_title' => 'Subject',
    'ticket_team' => 'Section',
    'ticket_text' => 'Description',
    'ticket_send' => 'Submit',
    'cancel' => 'Cancel',
    'ticket_done' => 'Ticket %s created.',
    'ticket_auto' => 'Received. Tickets are read on business days between 0800 and 1700.',
    'ticket_failed' => 'The ticket could not be saved. Please check the fields and try again.',
    'who_you' => 'Duty desk',
    'prio_high' => 'High',
    'prio_normal' => 'Normal',
    'prio_low' => 'Low',
    'who_dock' => 'Loading dock',
    'who_cases' => 'Case Services',
    'back_home' => 'Back to the home page',
    'handover_sign' => 'Sign off',
    'handover_signed' => 'Signed off',
    'search_elsewhere' => 'This searches cases only. For the rest, see:',
    'case_missing' => '%s is not in the current index.',
    'notice_missing' => 'There is no notice %s. After twelve months a notice is removed, unless its section keeps it.',
    'past_heading' => 'Earlier notices',
    'past_note' => 'After twelve months the issuing section decides whether a notice is kept.',
    'case_contact' => 'Guardian phone',
    'case_contact_text' => 'Not shown online, ask the desk',
    'case_next' => 'Next step',
    'case_due' => 'Due',
    'next_call' => 'Call the guardian in the daytime to confirm the address',
    'next_reply' => 'Wait for the address slip',
    'next_check' => 'Check the change of guardian form',
    'next_review' => 'Annual review',
    'shared_notes' => 'Shared notes',
);
