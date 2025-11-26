<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentUser extends Model
{
    use HasFactory;
    protected $table = 'assignment_user';
    protected $fillable = ['user_id', 'assignment_id', 'answer_text', 'submission_file', 'marks', 'status'];
    protected $appends = ['submission_file_url'];

    public function getSubmissionFileUrlAttribute() {
        return $this->submission_file ? url('storage/app/public/' . $this->submission_file) : null;
    }

    // ======== هذا هو الجزء الذي تمت إضافته ========
    /**
     * العلاقة لجلب الواجب (Task) المرتبط بهذا التقديم.
     */
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * العلاقة لجلب الطالب الذي قدم هذا الواجب.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // ===========================================
}