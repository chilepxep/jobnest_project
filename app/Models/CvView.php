<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvView extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'cv_views';

    protected $fillable = [
        'employer_id',
        'candidate_id',
        'cv_id',
        'company_order_id',
    ];

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Cv::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(CompanyOrder::class, 'company_order_id');
    }
}