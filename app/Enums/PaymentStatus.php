<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Uploaded = 'uploaded';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
