<?php

namespace App\Http\Controllers;

use App\Models\EmployeeProfile;
use App\Models\User;
use App\Models\WeeklyOffDay;
use App\Services\WorkingHoursCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleSettingsController extends Controller
{
    protected WorkingHoursCalculationService $calcService;

    public function __construct(WorkingHoursCalculationService $calcService)
    {
        $this->calcService = $calcService;
    }

    public function index()
    {
        /** @var User $authUser */
        $authUser = Auth::user();
        $nameParts = explode(' ', trim($authUser->name ?? 'User Name'), 2);
        $firstName = $nameParts[0] ?? 'User';
        $lastName = $nameParts[1] ?? '';
        $profile = $authUser->employeeProfile ?? new EmployeeProfile(['employee_name' => $authUser->name]);
        $city = $profile->department ?? 'New York';

        $user = [
            'name' => $firstName,
            'surname' => $lastName,
            'email' => $authUser->email,
            'city' => $city,
            'job_title' => $profile->job_title ?? 'Operations Lead',
            'avatar' => $authUser->avatar,
        ];

        $team = [
            ["AK", "Amira Khan", "Operations Manager", "Can edit"],
            ["LS", "Liam Scott", "Senior Designer", "Can view"],
            ["NR", "Nadia Rahman", "Project Coordinator", "Can view"],
            ["TP", "Tom Parker", "Logistics Lead", "Can edit"],
        ];

        $terms = [
            ["Acceptance of Terms", "By creating an account, accessing or otherwise using WorkFlow (the \"Service\"), you confirm that you have read, understood and agreed to be legally bound by this Agreement, together with any policies referred to in it, including our Privacy Policy and Acceptable Use rules. If you are using the Service on behalf of a company, team or other organization, you represent that you have the authority to accept these terms for that organization, and in that case \"you\" refers to both you and the organization. You must be at least eighteen years old, or the age of majority in your jurisdiction, to use the Service. If you do not agree with any part of this Agreement, you must not register for, access or continue to use the Service, and you should cancel any existing account immediately."],
            ["Description of the Service", "WorkFlow is a work scheduling and shift management platform that allows organizations and individuals to plan shifts, allocate working hours, record breaks, leave and holidays, generate schedules, review analytics and share information with team members. The Service is delivered over the internet and may be accessed through a web browser or supported applications. We continuously improve the Service and may add, change, suspend or remove features, integrations or limits at any time. Where a change materially reduces the core functionality you rely on, we will make reasonable efforts to notify you in advance, but we are not obliged to maintain any particular feature, interface, report format or calculation method for any minimum period."],
            ["Accounts and Security", "To use most parts of the Service you must register an account and provide accurate, current and complete information, including your name, work email address and any organization details we request. You agree to keep this information up to date. You are solely responsible for maintaining the confidentiality of your login credentials and for every action taken through your account, whether or not you authorized it. You must notify us without delay if you suspect any unauthorized access, loss of credentials or security breach. We may require additional verification, enforce password standards or enable multi-factor authentication to protect accounts, and we are not liable for any loss or damage arising from your failure to safeguard your credentials or to follow our security guidance."],
            ["Acceptable Use", "You agree to use the Service only for lawful business purposes and in accordance with this Agreement. You must not attempt to gain unauthorized access to the Service, other accounts or connected systems; interfere with or disrupt its integrity, performance or availability; upload or transmit viruses, malicious code or harmful content; probe, scan or test the vulnerability of the Service without written permission; use automated means such as bots or scrapers to extract data except through approved interfaces; resell, sublicense or provide the Service to third parties without our consent; or use the Service in any way that violates applicable law, employment regulations or the rights of other people. We may investigate suspected violations and may suspend or remove content or accounts where we reasonably believe this section has been breached."],
            ["Your Data", "You retain all ownership rights in the schedules, working hours, names, contact details, notes and other content that you or your organization submit to the Service (\"Your Data\"). You grant WorkFlow a limited, worldwide, non-exclusive license to host, store, process, transmit and display Your Data solely as necessary to provide, maintain, secure and improve the Service and to comply with law. You are responsible for the accuracy and legality of Your Data and for ensuring that you have all rights, notices and consents required to submit it, particularly where it relates to employees, contractors or other individuals. We may use aggregated and de-identified information that does not identify you or any individual to analyze usage and improve our products."],
            ["Privacy and Data Protection", "We handle personal data in accordance with our Privacy Policy and the data protection laws that apply to us. We apply reasonable technical and organizational measures, including encryption in transit, access controls and regular backups, to protect Your Data against loss, misuse and unauthorized disclosure, although no method of transmission or storage is completely secure and we cannot guarantee absolute security. Where you submit personal data about your staff, you act as the controller of that data and WorkFlow acts as your processor. You are responsible for informing your employees about how their information is used, for obtaining any consents required by law and for responding to requests from individuals about their data. We will notify you of a confirmed data breach affecting Your Data without undue delay."],
            ["Subscriptions and Payment", "Certain features of the Service may be offered under paid subscription plans. Fees are charged in advance for each billing period and renew automatically until you cancel. You authorize us and our payment processors to charge your chosen payment method for all applicable fees and taxes. Fees are non-refundable except where required by law or expressly stated in writing. We may change our prices or plan limits by giving at least thirty days' notice, and the new pricing will apply from your next renewal. If a payment fails or is disputed, we may suspend or restrict access to paid features until the outstanding amount is settled. You are responsible for any taxes, duties or levies that apply to your use of the Service, other than taxes based on our income."],
            ["Intellectual Property", "The Service, including its software, source code, user interface, design, text, graphics, logos, trademarks, documentation and all related intellectual property rights, is owned by WorkFlow or its licensors and is protected by copyright, trademark and other laws. Subject to your compliance with this Agreement, we grant you a limited, non-exclusive, non-transferable, revocable right to access and use the Service for your internal business purposes during your subscription. You must not copy, modify, translate, adapt, decompile, reverse engineer or create derivative works from any part of the Service, remove proprietary notices, or use our names or marks without prior written permission. If you give us feedback or suggestions, we may use them freely without obligation or compensation to you."],
            ["Third-Party Services", "The Service may connect with or rely on third-party products, such as calendar tools, payroll systems, messaging platforms, cloud providers and payment processors. Your use of any third-party service is governed by that provider's own terms and privacy practices, and we do not control and are not responsible for their availability, security, accuracy, content or conduct. Enabling an integration may allow information to be shared between WorkFlow and the third party, and you are responsible for reviewing and approving that exchange. We may modify or discontinue support for any integration at any time, and we are not liable for any loss or interruption that results from the acts, omissions or changes of a third-party provider."],
            ["Availability and Support", "We aim to keep the Service available and reliable, but we do not promise that it will be uninterrupted, timely, secure or free of errors. The Service may be unavailable from time to time due to scheduled maintenance, emergency repairs, network failures, third-party outages or events beyond our reasonable control. We will try to give advance notice of planned maintenance where practical. Support is provided through the channels and during the hours described on our website or in your plan. We will use reasonable efforts to respond to support requests and resolve issues, but response times are targets only and do not constitute a guarantee unless a separate written service agreement says otherwise."],
            ["Disclaimer of Warranties", "To the fullest extent permitted by law, the Service is provided \"as is\" and \"as available\", without warranties of any kind, whether express, implied or statutory, including implied warranties of merchantability, fitness for a particular purpose, title and non-infringement. We do not warrant that schedules, hour totals, break calculations, analytics or any other output generated by the Service will be accurate, complete or suitable for your needs. You are responsible for reviewing all generated information and for verifying it before relying on it for payroll, billing, labor-law compliance, safety planning or any other significant decision. Some jurisdictions do not allow certain exclusions, so parts of this section may not apply to you."],
            ["Limitation of Liability", "To the maximum extent permitted by law, WorkFlow, its affiliates, officers, employees and licensors will not be liable for any indirect, incidental, special, consequential, exemplary or punitive damages, or for any loss of profits, revenue, goodwill, business opportunity or data, arising out of or related to your use of or inability to use the Service, even if we have been advised of the possibility of such damages. Our total aggregate liability for all claims relating to the Service will not exceed the amount you paid to us for the Service in the twelve months immediately before the event giving rise to the claim. Nothing in this Agreement limits liability that cannot be limited under applicable law, including liability for fraud or willful misconduct."],
            ["Indemnification", "You agree to defend, indemnify and hold harmless WorkFlow and its affiliates, officers, employees and agents from and against any claims, liabilities, damages, losses and expenses, including reasonable legal fees, arising out of or connected with Your Data, your use of the Service in breach of this Agreement, your violation of any law or the rights of a third party, or any dispute between you and your employees, contractors or other users. We will notify you promptly of any claim for which we seek indemnification and will allow you reasonable cooperation, provided that we may participate with our own counsel at our own expense and you may not settle any claim in a way that imposes obligations on us without our prior written consent."],
            ["Termination", "You may stop using the Service and cancel your account at any time from your account settings or by contacting support. Cancellation takes effect at the end of the current billing period, and you will not receive a refund for any unused portion unless required by law. We may suspend or terminate your access immediately if you materially breach this Agreement, fail to pay fees when due, create risk or legal exposure for us or other users, or if we are required to do so by law. After termination you may request an export of Your Data within thirty days, after which we may delete it in accordance with our retention policy. Provisions that by their nature should survive termination, including ownership, disclaimers, liability limits and indemnities, will remain in effect."],
            ["Changes to This Agreement", "We may revise this Agreement from time to time to reflect changes in the Service, our business practices or legal requirements. When we make material changes, we will notify you by email, through the Service or by another reasonable method, and we will update the date at the top of this document. Unless a later date is stated, changes take effect when posted. If you continue to access or use the Service after the revised terms take effect, you accept the updated Agreement. If you do not agree with the changes, you must stop using the Service and cancel your account before the changes become effective, and your obligations for previous use will continue."],
            ["Governing Law and Contact", "This Agreement and any dispute arising out of or in connection with it are governed by the laws of the jurisdiction in which WorkFlow is established, without regard to conflict of law principles. Both parties agree to first try to resolve any dispute informally and in good faith by written notice and discussion for at least thirty days before starting formal proceedings. If a dispute is not resolved, it will be submitted to the competent courts of that jurisdiction, unless mandatory law gives you the right to bring a claim elsewhere. This Agreement forms the entire understanding between you and WorkFlow regarding the Service. For questions, notices or requests relating to these terms, please contact us at support@workflow.app."],
        ];

        $selectedDays = $authUser->weeklyOffDays()->pluck('day_of_week')->toArray();
        $primaryShift = $authUser->shifts()->first();
        $defaultBreakMinutes = $primaryShift ? $primaryShift->default_break_minutes : 60;

        return view('settings.schedule', compact('user', 'authUser', 'profile', 'selectedDays', 'defaultBreakMinutes', 'terms', 'team'));
    }

    public function updateAccount(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'city' => ['nullable', 'string', 'max:255'],
            'timezone' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'string', 'max:2000000'],
        ]);

        $fullName = trim($request->name . ' ' . ($request->surname ?? ''));
        $updateData = [
            'name' => $fullName,
            'email' => $request->email,
        ];
        if ($request->filled('photo')) {
            $updateData['avatar'] = $request->photo;
        }
        $user->update($updateData);

        $user->employeeProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'employee_name' => $fullName,
                'department' => $request->city ?? 'Operations',
            ]
        );

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Account settings saved successfully.']);
        }

        return back()->with('success', 'Account settings saved successfully.');
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Support both weekly_off_days array and working_days array
        $offDays = [];
        if ($request->has('weekly_off_days') && is_array($request->weekly_off_days)) {
            $offDays = array_map('intval', $request->weekly_off_days);
        } elseif ($request->has('working_days') && is_array($request->working_days)) {
            $workingDays = array_map('intval', $request->working_days);
            $allDays = [0, 1, 2, 3, 4, 5, 6];
            $offDays = array_values(array_diff($allDays, $workingDays));
        } else {
            // Default Sunday (0) and Saturday (6) as off if nothing passed
            $offDays = [0, 6];
        }

        $defaultBreak = (int) ($request->input('default_break_minutes') ?? 60);
        $applyMode = $request->input('apply_to_schedule', 'future_only');

        // 1. Sync Weekly Off Days in MySQL
        $user->weeklyOffDays()->delete();
        foreach ($offDays as $dayOfWeek) {
            $user->weeklyOffDays()->create([
                'day_of_week' => (int) $dayOfWeek,
            ]);
        }

        // 2. Update default break in user's shifts
        $user->shifts()->update(['default_break_minutes' => $defaultBreak]);

        // 3. Apply to schedule days if requested
        $activeSchedule = $user->activeSchedule();

        if ($activeSchedule && $applyMode !== 'none') {
            $query = $activeSchedule->days();
            if ($applyMode === 'future_only') {
                $query->where('work_date', '>=', Carbon::today()->format('Y-m-d'));
            }

            $days = $query->get();
            $primaryShift = $user->shifts()->first();

            foreach ($days as $day) {
                if ($day->is_manually_edited && $applyMode !== 'entire_schedule') {
                    continue;
                }

                $isOff = in_array($day->day_of_week, $offDays);
                if ($isOff) {
                    $day->update([
                        'status' => 'OFF',
                        'shift_id' => null,
                        'time_in' => null,
                        'time_out' => null,
                        'break_minutes' => 0,
                        'working_minutes' => 0,
                        'notes' => 'Weekly Off',
                    ]);
                } else {
                    $shift = $day->shift ?? $primaryShift;
                    $timeIn = $shift ? substr($shift->start_time, 0, 5) : '09:00';
                    $timeOut = $shift ? substr($shift->end_time, 0, 5) : '17:00';

                    $calc = $this->calcService->calculateNetWorkingMinutes($timeIn, $timeOut, $defaultBreak, 'WORKING');

                    $day->update([
                        'status' => 'WORKING',
                        'shift_id' => $shift?->id,
                        'time_in' => $timeIn,
                        'time_out' => $timeOut,
                        'break_minutes' => $defaultBreak,
                        'working_minutes' => $calc['net_working_minutes'],
                        'notes' => 'Generated Shift',
                    ]);
                }
            }
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Schedule settings updated successfully.']);
        }

        return back()->with('success', 'Schedule settings updated successfully.');
    }
}
