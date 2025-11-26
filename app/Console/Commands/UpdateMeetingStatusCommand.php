<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Meeting;
use Carbon\Carbon;

class UpdateMeetingStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     * @var string
     */
    protected $signature = 'meetings:update-status';

    /**
     * The console command description.
     * @var string
     */
    protected $description = 'Updates the status of meetings from upcoming to finished based on their end time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for meetings to update...');

        // 1. ابحث عن جميع الاجتماعات التي حالتها 'upcoming'
        $meetingsToUpdate = Meeting::where('status', 'upcoming')->get();

        $updatedCount = 0;

        foreach ($meetingsToUpdate as $meeting) {
            // 2. لكل اجتماع، قم بإنشاء كائن DateTime كامل لوقت النهاية
            // (تأكد من أن $casts في موديل Meeting صحيح)
            $endDateTime = $meeting->scheduled_at->copy()->setTimeFromTimeString($meeting->ends_at->toTimeString());
            
            // 3. تحقق مما إذا كان الوقت الحالي قد تجاوز وقت النهاية
            if (Carbon::now()->gt($endDateTime)) {
                
                // 4. إذا كان كذلك، قم بتحديث الحالة في قاعدة البيانات
                $meeting->status = 'finished';
                $meeting->save();

                $updatedCount++;
                $this->line("Updated meeting #{$meeting->id} ('{$meeting->title}') to finished.");
            }
        }

        $this->info("Update complete. {$updatedCount} meetings were updated.");
        return 0; // Command successful
    }
}