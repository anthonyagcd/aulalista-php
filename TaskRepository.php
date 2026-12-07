<?php
declare(strict_types=1);
final class TaskRepository
{
    public function __construct(private PDO $db)
    {
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->exec('CREATE TABLE IF NOT EXISTS tasks (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL CHECK(length(title) <= 100), due_date TEXT NULL, priority TEXT NOT NULL CHECK(priority IN ("baja", "media", "alta")), done INTEGER NOT NULL DEFAULT 0, created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP)');
    }
    public function all(string $filter = 'todas'): array
    {
        $where = match ($filter) { 'pendientes' => 'WHERE done = 0', 'completadas' => 'WHERE done = 1', default => '' };
        $rows = $this->db->query("SELECT id,title,due_date,priority,done,created_at FROM tasks {$where} ORDER BY done ASC,(due_date IS NULL) ASC,due_date ASC,id DESC")->fetchAll(PDO::FETCH_ASSOC);
        return array_map(static function(array $row): array { $row['id']=(int)$row['id']; $row['done']=(bool)$row['done']; return $row; }, $rows);
    }
    public function create(string $title, ?string $dueDate, string $priority): void
    {
        $stmt=$this->db->prepare('INSERT INTO tasks(title,due_date,priority) VALUES(:title,:due_date,:priority)');
        $stmt->execute(['title'=>$title,'due_date'=>$dueDate,'priority'=>$priority]);
    }
    public function toggle(int $id): void
    {
        $stmt=$this->db->prepare('UPDATE tasks SET done=CASE done WHEN 0 THEN 1 ELSE 0 END WHERE id=:id'); $stmt->execute(['id'=>$id]);
    }
    public function delete(int $id): void
    {
        $stmt=$this->db->prepare('DELETE FROM tasks WHERE id=:id'); $stmt->execute(['id'=>$id]);
    }
    public function summary(): array
    {
        $row=$this->db->query("SELECT COUNT(*) total,COALESCE(SUM(done),0) done,COALESCE(SUM(CASE WHEN done=0 THEN 1 ELSE 0 END),0) pending,COALESCE(SUM(CASE WHEN done=0 AND due_date<date('now','localtime') THEN 1 ELSE 0 END),0) overdue FROM tasks")->fetch(PDO::FETCH_ASSOC);
        return array_map('intval',$row);
    }
}
