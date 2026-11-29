<?php
// Small course demonstration: class/object, constructor/destructor and static method.
class WanderlyUtility {
  private static int $instances = 0;
  public function __construct() { self::$instances++; }
  public static function instanceCount(): int { return self::$instances; }
  public static function safeSlug(string $value): string { return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $value), '-')); }
  public function __destruct() { /* lifecycle demonstration */ }
}
class TripModel {
  protected PDO $db;
  public function __construct(PDO $db) { $this->db=$db; }
  public function byUser(int $userId): array { $s=$this->db->prepare('SELECT * FROM trips WHERE user_id=? ORDER BY created_at DESC');$s->execute([$userId]);return $s->fetchAll(); }
}
?>
