<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class UserGuideController extends Controller
{
    public function index()
    {
        $sections = self::sections();
        $cheatSheet = self::cheatSheet();

        return view('guide.index', compact('sections', 'cheatSheet'));
    }

    public function downloadPdf()
    {
        $sections = self::sections();
        $cheatSheet = self::cheatSheet();

        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0755, true);
        }
        if (!is_dir($fontDir) || !is_writable($fontDir)) {
            $fontDir = sys_get_temp_dir();
        }

        $bundledCacheDir = base_path('storage/fonts');
        if (is_dir($bundledCacheDir) && realpath($fontDir) !== realpath($bundledCacheDir)) {
            foreach (glob($bundledCacheDir . '/*.json') ?: [] as $cacheFile) {
                $target = $fontDir . DIRECTORY_SEPARATOR . basename($cacheFile);
                if (!file_exists($target)) {
                    @copy($cacheFile, $target);
                }
            }
        }

        $pdf = Pdf::loadView('guide.pdf', compact('sections', 'cheatSheet'))
            ->setOption('font_dir', $fontDir)
            ->setOption('font_cache', $fontDir)
            ->setOption('temp_dir', sys_get_temp_dir())
            ->setPaper('a4', 'portrait');

        return $pdf->download('Gold-Plus-Hotel-User-Guide.pdf');
    }

    /**
     * Kid-friendly, step-by-step guide sections shared between the web page and PDF.
     */
    public static function sections(): array
    {
        return [
            [
                'number' => '1',
                'title' => 'Logging In & Your Home Screen',
                'who' => 'Everyone',
                'color' => '#1d2e28',
                'screenshot' => 'images/guide/01-dashboard.jpg',
                'screenshot_caption' => 'Your home screen (Command Center) with the left menu and quick buttons.',
                'summary' => 'Think of this system like a smart digital notebook for the whole hotel. Every job has its own simple screen, and you only see the buttons your boss gave you permission to use.',
                'steps' => [
                    'Open the website and type your Email and Password, then click Log In.',
                    'You will land on your Dashboard (your home screen).',
                    'Use the left menu (on phones, tap the 3-line menu button at the top left) to jump to your work.',
                    'When you finish work, click your name at the top right and press Sign out.',
                ],
                'tip' => 'If a button is missing (like Edit or Delete), it means only your Admin or Supervisor has permission for that action.',
            ],
            [
                'number' => '2',
                'title' => 'Adding Guests & Companies',
                'who' => 'Front Desk & Admin',
                'color' => '#2563eb',
                'screenshot' => 'images/guide/02-customers.jpg',
                'screenshot_caption' => 'Guests / Customers screen for adding and editing guests or companies.',
                'summary' => 'Before booking a room for someone, make sure their name is saved in the Guests list.',
                'steps' => [
                    'Click Guests / Customers on the left menu.',
                    'Click Add Guest (or Add New Customer).',
                    'Type the guest Name and Phone Number. If they belong to a company, pick Organization.',
                    'Click Save. You can click Edit later if you have Edit permission.',
                ],
                'tip' => 'If a company pays for many guests, add the company under Organizations first so you can print one combined receipt for them!',
            ],
            [
                'number' => '3',
                'title' => 'Booking a Room, Check-In & Check-Out',
                'who' => 'Front Desk',
                'color' => '#059669',
                'screenshot' => 'images/guide/03-bookings.jpg',
                'screenshot_caption' => 'Bookings & Check-ins list showing guest stays and room status.',
                'summary' => 'Follow these 3 simple steps from when a guest arrives until they go home.',
                'steps' => [
                    'New Booking: Click Bookings & Check-ins -> New Booking. Pick the Guest, pick an Available Room, pick Check-in & Check-out dates, and click Save.',
                    'Check-In (Guest Arrives): Open the booking and click the green Check In Guest button. The room automatically turns Occupied.',
                    'Check-Out (Guest Leaves): Open the booking and click Check Out Guest (Generate Bill).',
                    'Pending Order Alert: If the guest still has unfinished Kitchen, Bar, or Laundry orders, a yellow warning box pops up so you do not forget to finish or include them!',
                ],
                'tip' => 'As soon as you click Check Out, the system automatically creates the guest bill AND sends a cleaning task to Housekeeping!',
            ],
            [
                'number' => '4',
                'title' => 'Kitchen & Food Menu',
                'who' => 'Kitchen & Front Desk',
                'color' => '#d97706',
                'screenshot' => 'images/guide/04-kitchen.jpg',
                'screenshot_caption' => 'Kitchen Food Menu screen showing prices and availability.',
                'summary' => 'Take food orders for room guests or walk-in visitors, and keep the food menu up to date.',
                'steps' => [
                    'Take Food Order: Click Kitchen -> Orders -> New Order. Pick Room Guest (or Walk-in), pick the food items and quantities, then click Save.',
                    'Update Order Progress: Mark orders as Pending -> Preparing -> Ready -> Served (or Cancelled).',
                    'Add or Change Menu Items: Click Kitchen -> Food Menu. Admins save changes right away. Staff changes go to Item Approvals for the Admin to approve first.',
                ],
                'tip' => 'If the food order is linked to a checked-in room guest, the food cost is added to their hotel bill automatically!',
            ],
            [
                'number' => '5',
                'title' => 'Bar Orders & Drink Stock',
                'who' => 'Bar & Front Desk',
                'color' => '#7c3aed',
                'screenshot' => 'images/guide/05-bar.jpg',
                'screenshot_caption' => 'Bar Inventory screen showing drink prices, stock levels, and expiry alerts.',
                'summary' => 'Sell drinks and keep track of how many bottles or cans are left in stock.',
                'steps' => [
                    'Sell a Drink: Click Bar -> Orders -> New Order. Choose the guest or walk-in customer, pick the drinks, and save.',
                    'Check Stock & Expiry: Click Bar -> Inventory. Red means expired or out of stock; yellow means running low or expiring soon.',
                    'Add New Drinks: Click Add New Item. Staff requests wait for Admin approval before showing up on the menu.',
                ],
                'tip' => 'The system stops you from selling more drinks than you actually have in stock!',
            ],
            [
                'number' => '6',
                'title' => 'Guest Laundry & Hotel Linen Stock',
                'who' => 'Laundry & Admin',
                'color' => '#0891b2',
                'screenshot' => 'images/guide/06-laundry.jpg',
                'screenshot_caption' => 'Laundry Inventory screen showing Clean Stock, Dirty Stock, Mark as Clean, and Restock.',
                'summary' => 'Laundry handles two things: washing guest clothes (for their bill) and keeping hotel bed sheets, pillows, bedspreads, and duvets clean.',
                'steps' => [
                    'Guest Clothes Order: Click Laundry -> Orders -> New Order. Enter the clothes, price, and save.',
                    'Add New Linen Stock: Click Laundry -> Inventory -> Restock (+). Type how many new pieces arrived. Admins add right away; Staff requests wait for Admin approval first.',
                    'Wash Dirty Linen: When Housekeeping sends dirty sheets/towels, click the soap icon (Mark as Clean) after washing to put them back into Available Clean Stock.',
                ],
                'tip' => 'Always check the Guest Laundry Order price is greater than 0 so the guest bill shows the right total.',
            ],
            [
                'number' => '7',
                'title' => 'Housekeeping (Cleaning Rooms & Daily Linen Pickup)',
                'who' => 'Housekeeping',
                'color' => '#0d9488',
                'screenshot' => 'images/guide/07-housekeeping.jpg',
                'screenshot_caption' => 'Housekeeping Linen Management table with Pick Qty for Day, Add Stock, and Return.',
                'summary' => 'Clean dirty rooms and pick up fresh bed sheets, pillows, bedspreads, and duvets for your daily work.',
                'steps' => [
                    'Clean a Room: Click Housekeeping on the left menu. Change task status from Pending -> In Progress (while cleaning) -> Completed (room becomes Available!).',
                    'Pick Clean Linen for the Day: Under Housekeeping Linen Management, choose the date, type how many Bed Sheets, Pillows, Bedspreads, or Duvets you need, and click Pick Selected Items & Deduct Stock.',
                    'Return Used or Extra Linen: Click Return next to an item, pick Dirty / Used (needs washing) or Unused Clean (goes right back to clean stock), and submit.',
                    'Add New Stock: Click Add Stock if new linen arrives. Staff additions go to Admin for approval before stock increases.',
                ],
                'tip' => 'When you pick linen for the day, the system automatically subtracts it from Available Clean Stock and tracks it under In Use!',
            ],
            [
                'number' => '8',
                'title' => 'Bills, Payments & Cashier Shifts',
                'who' => 'Front Desk, Cashiers & Admin',
                'color' => '#e11d48',
                'screenshot' => 'images/guide/08-bills-shifts.jpg',
                'screenshot_caption' => 'Bills & Payments screen showing guest totals, paid amounts, and balances in GH₵.',
                'summary' => 'Collect money safely, print small receipts, and count your cash drawer at the end of your shift.',
                'steps' => [
                    'Start Your Shift: Before taking money, go to Shifts & Drawers -> Open Shift. Type your shift name and starting cash.',
                    'Take a Payment: Click Bills & Payments -> open the guest bill -> choose Cash, Mobile Money, Card, or Bank Transfer, enter the amount, and click Record Payment.',
                    'Print Receipt: Click Download / Print Invoice to get a clean A5 receipt in GH₵.',
                    'Close Your Shift: At the end of work, go to Shifts & Drawers -> Close Shift and type the real cash you counted in the drawer.',
                ],
                'tip' => 'Every payment you collect while your shift is open is automatically tied to your cashier drawer!',
            ],
            [
                'number' => '9',
                'title' => 'Reporting Problems (Incidents)',
                'who' => 'Front Desk & Staff',
                'color' => '#ea580c',
                'screenshot' => 'images/guide/09-incidents.jpg',
                'screenshot_caption' => 'Incident Reports screen showing logged room issues and severity levels.',
                'summary' => 'If something breaks in a room (like an AC or TV) or a guest has a complaint, log it so nothing is forgotten.',
                'steps' => [
                    'Click Incident Reports on the left menu -> Report Incident.',
                    'Pick the Room or Guest, write a short title and what happened, and pick Low, Medium, High, or Emergency.',
                    'Once fixed, open the incident and change its status to Resolved.',
                ],
                'tip' => 'High and Emergency incidents show up right at the top of the Admin Command Center!',
            ],
            [
                'number' => '10',
                'title' => 'Admin Powers: Users, Edit/Delete Privileges & Approvals',
                'who' => 'Admin Only',
                'color' => '#334155',
                'screenshot' => 'images/guide/10-users-privileges.jpg',
                'screenshot_caption' => 'Add New Staff Member screen with View, Create, Edit, and Delete privilege checkboxes.',
                'summary' => 'Admins control who works in each department, what they can Edit or Delete, and approve staff requests.',
                'steps' => [
                    'Create a User with Privileges: Click Users & Staff -> Add User. Fill Name, Email, Phone, Department, Access Role Profile, and Password.',
                    'Pick Exact Privileges: In the System Privileges box below, check or uncheck View, Create, Edit, and Delete boxes (or click + All Edit / + All Delete). Then click Save User.',
                    'Approve Requests: Click Item Approvals (or check the yellow badge count) to Approve or Reject staff menu updates and stock additions.',
                    'Check Reports & Audit Trail: View Daily Sales, Department Reports, Guest Excel Exports, and Audit Trail to see every action taken in the hotel.',
                ],
                'tip' => 'Want a staff member to edit guest names without being able to delete bookings? Simply check Edit Guests and leave Delete Bookings unchecked!',
            ],
        ];
    }

    /**
     * Quick "I want to..." cheat sheet table.
     */
    public static function cheatSheet(): array
    {
        return [
            ['goal' => 'Check a guest in or out', 'where' => 'Bookings & Check-ins -> Open Booking -> Check In / Check Out'],
            ['goal' => 'Take a food or drink order', 'where' => 'Kitchen -> Orders (or Bar -> Orders) -> New Order'],
            ['goal' => 'Pick bed sheets or pillows for cleaning', 'where' => 'Housekeeping -> Pick Qty for Day -> Pick Selected Items & Deduct Stock'],
            ['goal' => 'Send dirty sheets to laundry', 'where' => 'Housekeeping -> Return -> Dirty / Used'],
            ['goal' => 'Mark washed sheets clean', 'where' => 'Laundry -> Inventory -> Soap Icon (Mark as Clean)'],
            ['goal' => 'Add new stock to linen items', 'where' => 'Housekeeping or Laundry Inventory -> Add Stock (Staff waits for Admin approval)'],
            ['goal' => 'Collect money & print receipt', 'where' => 'Bills & Payments -> Open Bill -> Record Payment -> Download Invoice'],
            ['goal' => 'Give a user Edit or Delete powers', 'where' => 'Users & Staff -> Add User / Edit User -> System Privileges boxes'],
            ['goal' => 'Approve staff item or stock requests', 'where' => 'Item Approvals -> Approve or Reject'],
        ];
    }
}
