<?php
function status_badge_class($status) {
    if ($status == "resolved") {
        return "badge-resolved";
    }
    if ($status == "in_progress") {
        return "badge-progress";
    }
    return "badge-open";
}

function status_label($status, $t) {
    if ($status == "resolved") {
        return $t['status_resolved'];
    }
    if ($status == "in_progress") {
        return $t['status_in_progress'];
    }
    return $t['status_open'];
}
?>
