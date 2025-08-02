<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuizContactFormRequest;
use App\Services\QuizContactFormService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuizContactFormController extends Controller
{
    public function __construct(
        protected QuizContactFormService $service
    ) {}

    public function index(): View
    {
        return view('pages.quizzes.inst-alexshtefan-ru');
    }

    public function store(QuizContactFormRequest $request): RedirectResponse
    {
        $this->service->processContactForm($request->validated());

        return redirect()->route('home.index');
    }
}
