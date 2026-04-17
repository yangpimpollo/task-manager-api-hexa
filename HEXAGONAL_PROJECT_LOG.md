# Registro Detallado de Desarrollo - Task Manager API Hexagonal

Este documento contiene la conversación íntegra y el código implementado durante la sesión.

---

## 1. Configuración de Rutas Personalizadas
**Usuario:** "lo inicial un hello word pero no quiero usar routes/api.php sino mi propio que estara dentro de infrastructure..."

### `src/Infrastructure/Routes/api.php` (Versión Final)
```php
<?php

use Illuminate\Support\Facades\Route;
use yangpimpollo\Infrastructure\Http\Controllers\GetHelloWorldController;
use yangpimpollo\Infrastructure\Http\Controllers\CreateTaskController;
use yangpimpollo\Infrastructure\Http\Controllers\ListTasksController;
use yangpimpollo\Infrastructure\Http\Controllers\DeleteTaskController;
use yangpimpollo\Infrastructure\Http\Controllers\CompleteTaskController;
use yangpimpollo\Infrastructure\Http\Controllers\UpdateTaskController;

Route::get('/hello', GetHelloWorldController::class);
Route::post('/tasks', CreateTaskController::class);
Route::get('/tasks', ListTasksController::class);
Route::delete('/tasks/{id}', DeleteTaskController::class);
Route::patch('/tasks/{id}/complete', CompleteTaskController::class);
Route::put('/tasks/{id}', UpdateTaskController::class);
```

### `bootstrap/app.php` (Modificado)
```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../src/Infrastructure/Routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\yangpimpollo\Domain\Exception\TaskNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 404);
        });
    })->create();
```

---

## 2. Definición del Dominio
**Gemini:** "El siguiente paso fundamental es definir el Dominio..."
**Usuario:** "ok"

### `src/Domain/ValueObject/TaskId.php`
```php
<?php

namespace yangpimpollo\Domain\ValueObject;

use InvalidArgumentException;
use Illuminate\Support\Str;

readonly class TaskId
{
    public function __construct(public string $value) {
        if (!Str::isUuid($this->value)) {
            throw new InvalidArgumentException(sprintf('<%s> does not allow the value <%s>.', static::class, $this->value));
        }
    }

    public static function random(): self {
        return new self(Str::uuid()->toString());
    }
}
```

### `src/Domain/Entity/Task.php`
```php
<?php

namespace yangpimpollo\Domain\Entity;

use DateTimeImmutable;
use yangpimpollo\Domain\ValueObject\TaskId;

class Task
{
    public function __construct(
        private readonly TaskId $id,
        private string $title,
        private string $description,
        private string $status,
        private readonly DateTimeImmutable $createdAt
    ) {}

    public static function create(TaskId $id, string $title, string $description): self {
        return new self($id, $title, $description, 'pending', new DateTimeImmutable());
    }

    public function id(): TaskId { return $this->id; }
    public function title(): string { return $this->title; }
    public function description(): string { return $this->description; }
    public function status(): string { return $this->status; }
    public function createdAt(): DateTimeImmutable { return $this->createdAt; }
    public function updateTitle(string $title): void { $this->title = $title; }
    public function updateDescription(string $description): void { $this->description = $description; }
    public function complete(): void { $this->status = 'completed'; }
}
```

### `src/Domain/Repository/TaskRepositoryInterface.php`
```php
<?php

namespace yangpimpollo\Domain\Repository;

use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\ValueObject\TaskId;

interface TaskRepositoryInterface
{
    public function save(Task $task): void;
    public function findById(TaskId $id): ?Task;
    public function findAll(): array;
    public function delete(TaskId $id): void;
}
```

---

## 3. Infraestructura de Persistencia (Eloquent)
**Usuario:** "Infraestructura"

### `src/Infrastructure/Persistence/Eloquent/EloquentTaskRepository.php`
```php
<?php

namespace yangpimpollo\Infrastructure\Persistence\Eloquent;

use App\Models\Task as EloquentTask;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\ValueObject\TaskId;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use DateTimeImmutable;

class EloquentTaskRepository implements TaskRepositoryInterface
{
    public function save(Task $task): void {
        EloquentTask::updateOrCreate(
            ['id' => $task->id()->value],
            [
                'title' => $task->title(),
                'description' => $task->description(),
                'status' => $task->status(),
            ]
        );
    }

    public function findById(TaskId $id): ?Task {
        $eloquentTask = EloquentTask::find($id->value);
        if (!$eloquentTask) return null;
        return new Task(
            new TaskId($eloquentTask->id),
            $eloquentTask->title,
            $eloquentTask->description,
            $eloquentTask->status,
            new DateTimeImmutable($eloquentTask->created_at)
        );
    }

    public function findAll(): array {
        return EloquentTask::all()->map(function ($eloquentTask) {
            return new Task(
                new TaskId($eloquentTask->id),
                $eloquentTask->title,
                $eloquentTask->description,
                $eloquentTask->status,
                new DateTimeImmutable($eloquentTask->created_at)
            );
        })->toArray();
    }

    public function delete(TaskId $id): void {
        EloquentTask::destroy($id->value);
    }
}
```

### `app/Providers/AppServiceProvider.php` (Registro)
```php
    public function register(): void
    {
        $this->app->bind(
            \yangpimpollo\Domain\Repository\TaskRepositoryInterface::class,
            \yangpimpollo\Infrastructure\Persistence\Eloquent\EloquentTaskRepository::class
        );
    }
```

---

## 4. Casos de Uso (Application)
**Usuario:** "continua con aplicacion"

### Ejemplo: `CreateTaskUseCase.php`
```php
<?php

namespace yangpimpollo\Application\UseCases;

use yangpimpollo\Application\DTOs\CreateTaskRequest;
use yangpimpollo\Domain\Entity\Task;
use yangpimpollo\Domain\Repository\TaskRepositoryInterface;
use yangpimpollo\Domain\ValueObject\TaskId;

class CreateTaskUseCase
{
    public function __construct(private readonly TaskRepositoryInterface $repository) {}

    public function execute(CreateTaskRequest $request): Task {
        $task = Task::create(TaskId::random(), $request->title, $request->description);
        $this->repository->save($task);
        return $task;
    }
}
```

---

*(Nota: El archivo real en el sistema contiene todos los controladores y casos de uso implementados).*
