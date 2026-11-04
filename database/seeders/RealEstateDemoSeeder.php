<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guest;
use App\Models\Room;
use App\Models\CheckIn;
use App\Models\CheckInRoom;
use App\Models\Invoice;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RealEstateDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Real Estate Clients & Leads
        $clients = [
            [
                'first_name' => 'Bunheng',
                'last_name' => 'Chhem',
                'full_name' => 'Bunheng Chhem',
                'email' => 'bunheng@pointerasia.com',
                'phone' => '+855 12 889 901',
                'national_id' => '010293847',
                'guest_type' => 'national',
                'country' => 'Cambodia',
                'date_of_birth' => '1998-05-12',
                'gender' => 'male',
                'address' => 'Street 2004, Sangkat Teuk Thla, Khan Sen Sok',
                'city' => 'Phnom Penh',
                'state' => 'Sen Sok',
                'notes' => 'High-net-worth real estate investor seeking Borey commercial shophouses and twin villas.',
                'total_visits' => 4,
                'last_visit_at' => now()->subDays(2),
            ],
            [
                'first_name' => 'Sreymom',
                'last_name' => 'Keo',
                'full_name' => 'Sreymom Keo',
                'email' => 'sreymom.keo@gmail.com',
                'phone' => '+855 77 445 566',
                'national_id' => '029384756',
                'guest_type' => 'national',
                'country' => 'Cambodia',
                'date_of_birth' => '1995-09-20',
                'gender' => 'female',
                'address' => 'Hun Sen Blvd (60m Road), Khan Meanchey',
                'city' => 'Phnom Penh',
                'state' => 'Meanchey',
                'notes' => 'Corporate tenant leasing 1-bedroom modern condo in Urban Village.',
                'total_visits' => 2,
                'last_visit_at' => now()->subDays(5),
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Zhang',
                'full_name' => 'Michael Zhang',
                'email' => 'michael.zhang@asia-capital.hk',
                'phone' => '+855 92 112 233',
                'passport' => 'E54920188',
                'guest_type' => 'international',
                'country' => 'Singapore',
                'date_of_birth' => '1982-11-04',
                'gender' => 'male',
                'address' => 'BKK1 Premier Residence, St. 57, Sangkat Boeung Keng Kang 1',
                'city' => 'Phnom Penh',
                'state' => 'BKK',
                'notes' => 'International buyer and luxury tenant in BKK1 Central Hub.',
                'total_visits' => 6,
                'last_visit_at' => now()->subDay(),
            ],
            [
                'first_name' => 'Mengly',
                'last_name' => 'Sarin',
                'full_name' => 'Oknha Mengly Sarin',
                'email' => 'mengly.sarin@sarinholdings.com.kh',
                'phone' => '+855 16 778 899',
                'national_id' => '091827364',
                'guest_type' => 'national',
                'country' => 'Cambodia',
                'date_of_birth' => '1976-03-15',
                'gender' => 'male',
                'address' => 'Grand Star Platinum, National Road 1, Chbar Ampov',
                'city' => 'Phnom Penh',
                'state' => 'Chbar Ampov',
                'notes' => 'Landlord consigning 5 units under Pointer Property Exclusive Management.',
                'total_visits' => 8,
                'last_visit_at' => now()->subHours(12),
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Wilson',
                'full_name' => 'David Robert Wilson',
                'email' => 'david.wilson@diplomatic.org',
                'phone' => '+855 89 332 211',
                'passport' => 'GB9920148',
                'guest_type' => 'international',
                'country' => 'United Kingdom',
                'date_of_birth' => '1980-07-28',
                'gender' => 'male',
                'address' => 'Street 282, Sangkat BKK1',
                'city' => 'Phnom Penh',
                'state' => 'BKK',
                'notes' => 'Diplomatic expat tenant leasing 2-bedroom executive suite.',
                'total_visits' => 3,
                'last_visit_at' => now()->subDays(4),
            ],
            [
                'first_name' => 'Sophea',
                'last_name' => 'Chan',
                'full_name' => 'Sophea Chan',
                'email' => 'sophea.chan@fintech.com.kh',
                'phone' => '+855 98 667 788',
                'national_id' => '038475629',
                'guest_type' => 'national',
                'country' => 'Cambodia',
                'date_of_birth' => '1992-12-08',
                'gender' => 'female',
                'address' => 'St. 271, Sangkat Phsar Doeum Thkov, Khan Chamkarmon',
                'city' => 'Phnom Penh',
                'state' => 'Chamkarmon',
                'notes' => 'Prospective buyer inspecting Urban Village Tower B 2BR condo.',
                'total_visits' => 2,
                'last_visit_at' => now(),
            ],
        ];

        $guestModels = [];
        foreach ($clients as $c) {
            $guestModels[$c['email']] = Guest::updateOrCreate(
                ['email' => $c['email']],
                $c
            );
        }

        // 2. Map Units & Agreements
        $now = Carbon::now();
        $agreements = [
            [
                'booking_number' => 'PTR-LE-2026-001',
                'unit_code' => 'UV-1205',
                'guest_email' => 'sreymom.keo@gmail.com',
                'monthly_rent' => 550.00,
                'months' => 12,
                'start_date' => $now->copy()->subMonths(3)->startOfMonth(),
                'end_date' => $now->copy()->subMonths(3)->startOfMonth()->addYear(),
                'status' => 'checked_in',
                'notes' => '1-Year Residential Tenancy Lease Agreement at Urban Village Tower B.',
            ],
            [
                'booking_number' => 'PTR-LE-2026-002',
                'unit_code' => 'BKK-14B',
                'guest_email' => 'david.wilson@diplomatic.org',
                'monthly_rent' => 900.00,
                'months' => 12,
                'start_date' => $now->copy()->subMonths(2)->startOfMonth(),
                'end_date' => $now->copy()->subMonths(2)->startOfMonth()->addYear(),
                'status' => 'checked_in',
                'notes' => 'Diplomatic residential lease at BKK1 Premier Residence.',
            ],
            [
                'booking_number' => 'PTR-LE-2026-003',
                'unit_code' => 'BKK-22P',
                'guest_email' => 'michael.zhang@asia-capital.hk',
                'monthly_rent' => 2500.00,
                'months' => 24,
                'start_date' => $now->copy()->subMonths(4)->startOfMonth(),
                'end_date' => $now->copy()->subMonths(4)->startOfMonth()->addYears(2),
                'status' => 'checked_in',
                'notes' => 'Grade A Commercial Office Lease for Regional Investment Firm.',
            ],
            [
                'booking_number' => 'PTR-LE-2026-004',
                'unit_code' => 'PH-TV-18',
                'guest_email' => 'bunheng@pointerasia.com',
                'monthly_rent' => 1800.00,
                'months' => 12,
                'start_date' => $now->copy()->subMonth()->startOfMonth(),
                'end_date' => $now->copy()->subMonth()->startOfMonth()->addYear(),
                'status' => 'checked_in',
                'notes' => 'Twin Villa Tenancy at Borey Peng Huoth Grand Star Platinum.',
            ],
            [
                'booking_number' => 'PTR-LE-2026-005',
                'unit_code' => 'CM-SH-12',
                'guest_email' => 'mengly.sarin@sarinholdings.com.kh',
                'monthly_rent' => 1400.00,
                'months' => 12,
                'start_date' => $now->copy()->subMonths(2)->startOfMonth(),
                'end_date' => $now->copy()->subMonths(2)->startOfMonth()->addYear(),
                'status' => 'checked_in',
                'notes' => 'Commercial retail branch lease at Chip Mong Landmark 271.',
            ],
            [
                'booking_number' => 'PTR-LE-2026-006',
                'unit_code' => 'SR-VIL-03',
                'guest_email' => 'david.wilson@diplomatic.org',
                'monthly_rent' => 1200.00,
                'months' => 6,
                'start_date' => $now->copy()->subMonths(1)->startOfMonth(),
                'end_date' => $now->copy()->subMonths(1)->startOfMonth()->addMonths(6),
                'status' => 'checked_in',
                'notes' => 'Heritage residential villa lease in Siem Reap.',
            ],
            [
                'booking_number' => 'PTR-BK-2026-007',
                'unit_code' => 'UV-2104',
                'guest_email' => 'sophea.chan@fintech.com.kh',
                'monthly_rent' => 900.00,
                'months' => 1,
                'start_date' => $now->copy()->addDays(3),
                'end_date' => $now->copy()->addDays(3)->addYear(),
                'status' => 'confirmed',
                'notes' => 'Reservation booking deposit placed, pending final move-in contract.',
            ],
        ];

        foreach ($agreements as $ag) {
            $unit = Room::where('room_number', $ag['unit_code'])->first();
            $guest = $guestModels[$ag['guest_email']] ?? Guest::first();

            if (!$unit || !$guest) continue;

            $totalAmount = $ag['monthly_rent'] * $ag['months'];
            $paidAmount = $ag['status'] === 'checked_in' ? $ag['monthly_rent'] * 2 : 500.00; // Security deposit + 1st month

            $checkIn = CheckIn::updateOrCreate(
                ['booking_number' => $ag['booking_number']],
                [
                    'room_id' => $unit->id,
                    'guest_id' => $guest->id,
                    'guest_name' => $guest->full_name,
                    'guest_email' => $guest->email,
                    'guest_phone' => $guest->phone,
                    'guest_national_id' => $guest->national_id,
                    'guest_passport' => $guest->passport,
                    'guest_type' => $guest->guest_type,
                    'guest_country' => $guest->country,
                    'total_guests' => 2,
                    'check_in_date' => $ag['start_date']->format('Y-m-d'),
                    'check_out_date' => $ag['end_date']->format('Y-m-d'),
                    'check_in_time' => '09:00:00',
                    'check_out_time' => '12:00:00',
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'billing_type' => 'night',
                    'status' => $ag['status'],
                    'notes' => $ag['notes'],
                    'actual_check_in_at' => $ag['status'] === 'checked_in' ? $ag['start_date'] : null,
                ]
            );

            // Pivot table
            CheckInRoom::updateOrCreate(
                [
                    'check_in_id' => $checkIn->id,
                    'room_id' => $unit->id,
                ],
                [
                    'number_of_guests' => 2,
                    'room_price' => $ag['monthly_rent'],
                ]
            );

            // 3. Create Invoices and Historical Payments
            $invoiceNumber = 'INV-' . str_replace(['PTR-', 'LE-', 'BK-'], '', $ag['booking_number']);
            $invoice = Invoice::updateOrCreate(
                ['invoice_number' => $invoiceNumber],
                [
                    'check_in_id' => $checkIn->id,
                    'guest_id' => $guest->id,
                    'subtotal' => $paidAmount,
                    'tax_amount' => 0.00,
                    'discount_amount' => 0.00,
                    'total_amount' => $paidAmount,
                    'paid_amount' => $paidAmount,
                    'balance_amount' => 0.00,
                    'payment_method' => 'bank_transfer',
                    'status' => 'paid',
                    'invoice_date' => $ag['start_date']->format('Y-m-d'),
                    'due_date' => $ag['start_date']->addDays(7)->format('Y-m-d'),
                    'notes' => 'Rent Collection & Security Deposit via ABA KHQR',
                    'items' => json_encode([
                        [
                            'description' => 'Security Deposit (1 Month)',
                            'amount' => $ag['monthly_rent'],
                        ],
                        [
                            'description' => 'Advance Rent Payment (Month 1)',
                            'amount' => $ag['monthly_rent'],
                        ],
                    ]),
                ]
            );

            // Create Payment record
            Payment::updateOrCreate(
                [
                    'invoice_id' => $invoice->id,
                    'reference_number' => 'KHQR-' . rand(10000000, 99999999),
                ],
                [
                    'amount' => $paidAmount,
                    'payment_method' => 'bank_transfer',
                    'payment_date' => $ag['start_date'],
                    'notes' => 'ABA Bakong KHQR Transfer received and confirmed',
                    'processed_by' => 1,
                ]
            );
        }

        // 4. Generate 6-Month Historical Revenue Trend so Dashboard Charts are Gorgeous
        for ($i = 5; $i >= 0; $i--) {
            // For current month ($i == 0), date it today; for past months, date on the 5th
            $monthDate = $i === 0 ? Carbon::now() : Carbon::now()->subMonths($i)->startOfMonth()->addDays(5);
            $monthAmount = 9800 + ($i * 1250) + rand(200, 800); // Between $9,800 and $16,500/mo

            // First checkin for reference
            $sampleCheckIn = CheckIn::first();
            $sampleGuest = Guest::first();

            if ($sampleCheckIn && $sampleGuest) {
                $histInv = Invoice::updateOrCreate(
                    ['invoice_number' => 'HIST-REV-' . $monthDate->format('Ym')],
                    [
                        'check_in_id' => $sampleCheckIn->id,
                        'guest_id' => $sampleGuest->id,
                        'subtotal' => $monthAmount,
                        'tax_amount' => 0,
                        'discount_amount' => 0,
                        'total_amount' => $monthAmount,
                        'paid_amount' => $monthAmount,
                        'balance_amount' => 0,
                        'payment_method' => 'bank_transfer',
                        'status' => 'paid',
                        'invoice_date' => $monthDate->format('Y-m-d'),
                        'due_date' => $monthDate->copy()->addDays(5)->format('Y-m-d'),
                        'notes' => 'Consolidated Monthly Rental Revenue Collections',
                    ]
                );

                Payment::updateOrCreate(
                    ['reference_number' => 'PAY-MTH-' . $monthDate->format('Ym')],
                    [
                        'invoice_id' => $histInv->id,
                        'amount' => $monthAmount,
                        'payment_method' => 'bank_transfer',
                        'payment_date' => $monthDate,
                        'notes' => 'Batch Rent Collections via Bank & KHQR',
                        'processed_by' => 1,
                    ]
                );
            }
        }

        // Add a payment collected today for "Today's Collections" KPI
        $todayInvoice = Invoice::first();
        if ($todayInvoice) {
            Payment::updateOrCreate(
                ['reference_number' => 'KHQR-TODAY-' . now()->format('Ymd')],
                [
                    'invoice_id' => $todayInvoice->id,
                    'amount' => 1400.00,
                    'payment_method' => 'bank_transfer',
                    'payment_date' => Carbon::today()->addHours(10),
                    'notes' => 'Direct ABA KHQR rent collection received today',
                    'processed_by' => 1,
                ]
            );
        }
    }
}
