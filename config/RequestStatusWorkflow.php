<?php

interface CredentialsRequestState
{
    public function allows($nextStatus);
}

class PendingRequestState implements CredentialsRequestState
{
    public function allows($nextStatus)
    {
        return $nextStatus === "processing";
    }
}

class ProcessingRequestState implements CredentialsRequestState
{
    public function allows($nextStatus)
    {
        return in_array($nextStatus, ["pending", "scheduled"], true);
    }
}

class ScheduledRequestState implements CredentialsRequestState
{
    public function allows($nextStatus)
    {
        return in_array($nextStatus, ["processing", "claimed"], true);
    }
}

class ClaimedRequestState implements CredentialsRequestState
{
    public function allows($nextStatus)
    {
        return in_array($nextStatus, ["pending", "processing", "scheduled"], true);
    }
}

class RequestStatusStateFactory
{
    public static function create($status)
    {
        switch ($status) {
            case "pending":
                return new PendingRequestState();
            case "processing":
                return new ProcessingRequestState();
            case "scheduled":
                return new ScheduledRequestState();
            case "claimed":
                return new ClaimedRequestState();
            default:
                return null;
        }
    }
}

class RequestStatusWorkflow
{
    public function canTransition($currentStatus, $nextStatus)
    {
        $state = RequestStatusStateFactory::create($currentStatus);

        return $state !== null && $state->allows($nextStatus);
    }
}

?>
