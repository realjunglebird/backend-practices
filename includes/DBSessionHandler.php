<?php
class DBSessionHandler implements SessionHandlerInterface {
    private $mysqli;

    public function __construct($mysqli) {
        $this->mysqli = $mysqli;
    }

    public function open($path, $name): bool { return true; }
    public function close(): bool { return true; }

    public function read($id): string|false {
        $stmt = $this->mysqli->prepare("SELECT data FROM sessions WHERE id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $row['data'];
        }
        return "";
    }

    public function write($id, $data): bool {
        $time = time();
        $stmt = $this->mysqli->prepare("REPLACE INTO sessions (id, data, last_accessed) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $id, $data, $time);
        return $stmt->execute();
    }

    public function destroy($id): bool {
        $stmt = $this->mysqli->prepare("DELETE FROM sessions WHERE id = ?");
        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }

    public function gc($max_lifetime): int|false {
        $old = time() - $max_lifetime;
        $stmt = $this->mysqli->prepare("DELETE FROM sessions WHERE last_accessed < ?");
        $stmt->bind_param("i", $old);
        $stmt->execute();
        return $stmt->affected_rows;
    }
}
