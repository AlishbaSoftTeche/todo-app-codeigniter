<?= $this->include('templates/header') ?>

<div class="row">
    <div class="col-md-6 offset-md-3">
        <h3 class="mb-3">My ToDo List</h3>
        <form id="todoForm">
            <div class="input-group mb-3">
                <input type="text" name="title" id="title" class="form-control" placeholder="New Task">
                <button type="submit" class="btn btn-primary">Add</button>
            </div>
        </form>
        <ul class="list-group" id="todoList">
            <?php foreach($todos as $todo): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="<?= $todo['is_done'] ? 'text-decoration-line-through' : '' ?>">
                        <?= esc($todo['title']) ?>
                    </span>
                    <div>
                        <button class="btn btn-sm btn-success toggleTodo" data-id="<?= $todo['id'] ?>">
                            <?= $todo['is_done'] ? 'Undo' : 'Done' ?>
                        </button>
                        <button class="btn btn-sm btn-danger deleteTodo" data-id="<?= $todo['id'] ?>">Delete</button>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<script>
$(function(){
    $('#todoForm').on('submit', function(e){
        e.preventDefault();
        $.post("<?= base_url('todo/add') ?>", {title: $('#title').val()}, function(res){
            location.reload();
        });
    });

    $('.toggleTodo').on('click', function(){
        $.post("<?= base_url('todo/toggle') ?>", {id: $(this).data('id')}, function(res){
            location.reload();
        });
    });

    $('.deleteTodo').on('click', function(){
        $.post("<?= base_url('todo/delete') ?>", {id: $(this).data('id')}, function(res){
            location.reload();
        });
    });
});
</script>

<?= $this->include('templates/footer') ?>
