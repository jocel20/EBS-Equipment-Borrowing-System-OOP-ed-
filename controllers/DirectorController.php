<?php
require_once __DIR__ . '/../models/Request.php';
require_once __DIR__ . '/../models/Notification.php';

class DirectorController {
    private $requestModel;
    private $notificationModel;

    public function __construct($db) {
        $this->requestModel = new Request($db);
        $this->notificationModel = new Notification($db);
    }

    public function getPendingRequests() {
        return $this->requestModel->getPendingRequestsForDirector();
    }

    public function markRequestAsSeen($requestId, $noteText) {
        if ($this->requestModel->markAsSeenDirector($requestId, 'Director')) {
            if ($this->requestModel->updateStatusToApproved($requestId)) {
                if ($this->requestModel->addNoteToRequest($requestId, $noteText)) {
                    $this->notificationModel->createNotification(
                        $requestId,
                        "Request #$requestId has been approved by the Director with a note."
                    );
                    return ['success' => true, 'message' => "Request marked as seen successfully."];
                }
                return ['success' => false, 'message' => "Failed to save the note."];
            }
            return ['success' => false, 'message' => "Failed to update request status."];
        }
        return ['success' => false, 'message' => "Failed to mark request as seen."];
    }
}
?>