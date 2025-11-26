<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintAttachment extends Model
{
    use HasFactory;
    protected $fillable = ['complaint_id', 'file_path', 'original_name'];
    protected $appends = ['url'];

    public function getUrlAttribute() {
        return $this->file_path ? url('storage/app/public/' . $this->file_path) : null;
    }
}