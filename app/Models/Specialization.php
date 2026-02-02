<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Specialization extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'degree_id',
        'name',
        'active_status',
        'created_by',
        'updated_by',
    ];
    protected $casts = [
        'active_status' => 'boolean',
    ];
    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
