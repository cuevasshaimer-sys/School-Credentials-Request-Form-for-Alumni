<?php

class RequestDataFacade
{
    private $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function getForUser($userid)
    {
        $stmt = $this->connection->prepare(
            "SELECT idno, fullname, yeargraduated, programcode
             FROM userinfo
             WHERE userid = ?"
        );

        if (!$stmt) {
            throw new RuntimeException($this->connection->error);
        }

        $stmt->bind_param("i", $userid);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        $purposeResult = $this->connection->query(
            "SELECT typeid, typename
             FROM credentials_request_type
             ORDER BY typeid ASC"
        );

        if (!$purposeResult) {
            throw new RuntimeException($this->connection->error);
        }

        $purposes = [];
        while ($row = $purposeResult->fetch_assoc()) {
            $purposes[] = $row;
        }

        $documentResult = $this->connection->query(
            "SELECT
                r.typeid,
                d.docid,
                d.document,
                d.fee
             FROM credentials_request_type_doc r
             INNER JOIN credentials_doc d
                ON FIND_IN_SET(d.docid, r.credentials_docs) > 0
             ORDER BY r.typeid, d.docid"
        );

        if (!$documentResult) {
            throw new RuntimeException($this->connection->error);
        }

        $documents = [];
        while ($row = $documentResult->fetch_assoc()) {
            $documents[] = $row;
        }

        return [
            "user" => $user,
            "purposes" => $purposes,
            "documents" => $documents
        ];
    }
}

?>
