<?php
/* includes/resources.php — Free/Premium access rule for academic files. */

/** Single place that decides who may open a resource. A payment/subscription check can be added here later
    (e.g. "or user has an active subscription") without touching any other code. */
function can_access_resource(array $resource, ?array $user): bool
{
    if ($resource['access'] === 'free') return true;
    if (!$user) return false;
    if ($user['role'] === 'admin') return true;
    return $user['role'] === 'lecturer' && (int) $resource['uploader_id'] === (int) $user['id'];   // lecturers can always open their own files
}
