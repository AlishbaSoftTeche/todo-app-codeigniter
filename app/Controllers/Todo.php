<?php
namespace App\Controllers;

use App\Models\TodoModel;
use CodeIgniter\Controller;

class Todo extends Controller {
    protected $todoModel;

    public function __construct() {
        $this->todoModel = new TodoModel();
    }

    public function index() {
        if (! session()->get('isLoggedIn')) return redirect()->to('/login');

        $data['todos'] = $this->todoModel
            ->where('user_id', session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('templates/header')
            . view('todo/index', $data)
            . view('templates/footer');
    }

    public function add() {
        if (! session()->get('isLoggedIn')) return redirect()->to('/login');

        $title = $this->request->getPost('title');
        if ($title) {
            $this->todoModel->insert([
                'user_id' => session()->get('user_id'),
                'title'   => $title,
                'is_done' => 0
            ]);
        }
        return redirect()->to('/todo');
    }

    public function toggle($id) {
        if (! session()->get('isLoggedIn')) return redirect()->to('/login');

        $todo = $this->todoModel->find($id);
        if ($todo && $todo['user_id'] == session()->get('user_id')) {
            $this->todoModel->update($id, ['is_done' => $todo['is_done'] ? 0 : 1]);
        }
        return redirect()->to('/todo');
    }

    public function delete($id) {
        if (! session()->get('isLoggedIn')) return redirect()->to('/login');

        $todo = $this->todoModel->find($id);
        if ($todo && $todo['user_id'] == session()->get('user_id')) {
            $this->todoModel->delete($id);
        }
        return redirect()->to('/todo');
    }
}
