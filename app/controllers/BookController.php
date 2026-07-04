<?php
/**
 * Book Controller - Catalogue CRUD
 */

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/Book.php';

class BookController extends Controller
{
    private Book $bookModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
        $this->bookModel = new Book();
    }

    /**
     * List books with search, filter, pagination
     */
    public function index(): void
    {
        $search = $this->input('search', '');
        $genre  = $this->input('genre', '');
        $page   = max(1, (int) $this->input('page', 1));
        $perPage = (int) ($this->config['ITEMS_PER_PAGE'] ?? 10);

        $total = $this->bookModel->countAll($search, $genre);
        $pagination = new Pagination($total, $perPage, $page);
        $books = $this->bookModel->getAll($search, $genre, $perPage, $pagination->offset);
        $genres = $this->bookModel->getGenres();

        $baseUrl = rtrim($this->config['BASE_URL'], '/') . '/book?search=' . urlencode($search) . '&genre=' . urlencode($genre);

        $this->view('books/index', [
            'books'      => $books,
            'genres'     => $genres,
            'search'     => $search,
            'genre'      => $genre,
            'pagination' => $pagination,
            'paginationLinks' => $pagination->links($baseUrl),
            'canEdit'    => Auth::hasRole(['admin', 'librarian']),
        ]);
    }

    /**
     * Show create book form
     */
    public function create(): void
    {
        Auth::requireRole(['admin', 'librarian']);
        $genres = $this->bookModel->getGenres();

        $this->view('books/create', ['genres' => $genres, 'book' => null]);
    }

    /**
     * Store new book
     */
    public function store(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('book/create');
            return;
        }

        $data = [
            'isbn'             => $this->input('isbn'),
            'title'            => $this->input('title'),
            'author'           => $this->input('author'),
            'genre'            => $this->input('genre'),
            'publisher'        => $this->input('publisher'),
            'publication_year' => $this->input('publication_year'),
            'total_copies'     => $this->input('total_copies', 1),
            'description'      => $this->input('description'),
        ];

        $validator = new Validation();
        $validator->required($data, ['isbn', 'title', 'author', 'genre'])
                  ->numericMin($data['total_copies'], 1, 'total_copies');

        if ($validator->fails()) {
            Flash::error($validator->firstError());
            $this->redirect('book/create');
            return;
        }

        if ($this->bookModel->findByIsbn($data['isbn'])) {
            Flash::error('ISBN already exists.');
            $this->redirect('book/create');
            return;
        }

        $this->bookModel->create($data);
        Flash::success('Book added successfully.');
        $this->redirect('book');
    }

    /**
     * Show edit form
     */
    public function edit(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        $book = $this->bookModel->findById($id);
        if (!$book) {
            Flash::error('Book not found.');
            $this->redirect('book');
            return;
        }

        $genres = $this->bookModel->getGenres();
        $this->view('books/edit', ['book' => $book, 'genres' => $genres]);
    }

    /**
     * Update book
     */
    public function update(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('book/edit/' . $id);
            return;
        }

        $book = $this->bookModel->findById($id);
        if (!$book) {
            Flash::error('Book not found.');
            $this->redirect('book');
            return;
        }

        $data = [
            'isbn'             => $this->input('isbn'),
            'title'            => $this->input('title'),
            'author'           => $this->input('author'),
            'genre'            => $this->input('genre'),
            'publisher'        => $this->input('publisher'),
            'publication_year' => $this->input('publication_year'),
            'total_copies'     => $this->input('total_copies'),
            'description'      => $this->input('description'),
        ];

        $validator = new Validation();
        $validator->required($data, ['isbn', 'title', 'author', 'genre'])
                  ->numericMin($data['total_copies'], 1, 'total_copies');

        if ($validator->fails()) {
            Flash::error($validator->firstError());
            $this->redirect('book/edit/' . $id);
            return;
        }

        if ($this->bookModel->findByIsbn($data['isbn'], $id)) {
            Flash::error('ISBN already exists.');
            $this->redirect('book/edit/' . $id);
            return;
        }

        $this->bookModel->update($id, $data);
        Flash::success('Book updated successfully.');
        $this->redirect('book');
    }

    /**
     * Delete book
     */
    public function delete(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('book');
            return;
        }

        $result = $this->bookModel->delete($id);
        Flash::set($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('book');
    }
}
