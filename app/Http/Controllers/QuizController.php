<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class QuizController extends Controller
{
    /**
     * Hiển thị quiz với 30 câu hỏi ngẫu nhiên
     */
    public function showQuiz()
    {
        // Load ngẫu nhiên 30 câu hỏi (lọc status 'active')
        $questions = Question::where('status', 'active')
                             ->inRandomOrder()
                             ->limit(30)
                             ->get();

        // Nếu không đủ 30 câu, lấy tất cả available
        if ($questions->count() < 30) {
            $questions = Question::where('status', 'active')->get();
        }

        // Reset keys và gán số thứ tự 1-N
        $questions = $questions->values()->map(function ($question, $index) {
            $question->question_number = $index + 1;
            return $question;
        });

        // Tạo mapping: question_number => question_id
        $questionMapping = [];
        foreach ($questions as $question) {
            $questionMapping[$question->question_number] = $question->id;
        }

        // Lưu mapping vào session để chấm điểm
        Session::put('quiz_question_mapping', $questionMapping);

        return view('quiz.r_quiz', compact('questions'));
    }

    /**
     * Xử lý submit và chấm điểm
     */
    public function submitQuiz(Request $request)
    {
        $score = 0;
        $total = $request->input('total_questions', 30); // Lấy từ hidden field
        $userId = Auth::id(); // null nếu không login
        $answers = $request->except('_token');

        // Lấy mapping từ session
        $questionMapping = Session::get('quiz_question_mapping', []);

        // Debug: Log answers nhận được
        \Log::info('Answers received:', $answers);

        foreach ($answers as $key => $value) {
            // Chỉ xử lý keys bắt đầu bằng 'q' (q1, q2, q3...)
            if (str_starts_with($key, 'q') && is_string($value)) {
                $questionNumber = (int) substr($key, 1); // q1 → 1, q2 → 2
                
                // Lấy question ID từ mapping
                $questionId = $questionMapping[$questionNumber] ?? null;
                
                if ($questionId) {
                    $question = Question::find($questionId);
                    
                    if ($question) {
                        // So sánh đáp án (không phân biệt hoa thường)
                        $selectedAnswer = strtoupper(trim($value));
                        $correctAnswer = strtoupper(trim($question->ansright));
                        
                        $isCorrect = $selectedAnswer === $correctAnswer;
                        
                        // Tăng điểm nếu đúng
                        if ($isCorrect) {
                            $score++;
                        }

                        // Lưu kết quả vào bảng results (nếu có)
                        try {
                            Result::create([
                                'user_id' => $userId,
                                'question_id' => $questionId,
                                'selected_ans' => $value,
                                'is_correct' => $isCorrect,
                            ]);
                        } catch (\Exception $e) {
                            // Bỏ qua nếu bảng results chưa tồn tại
                            \Log::warning('Cannot save result: ' . $e->getMessage());
                        }

                        // Debug log
                        \Log::info("Q{$questionNumber} (ID:{$questionId}): {$value} vs {$question->ansright} = " . ($isCorrect ? 'CORRECT' : 'WRONG'));
                    } else {
                        \Log::warning("Question ID {$questionId} not found");
                    }
                } else {
                    \Log::warning("No mapping for question number {$questionNumber}");
                }
            }
        }

        // Tính phần trăm
        $percentage = round(($score / $total) * 100, 1);

        // Xóa session mapping
        Session::forget('quiz_question_mapping');

        // Lưu kết quả vào session để hiển thị
        Session::flash('score', $score);
        Session::flash('total', $total);
        Session::flash('percentage', $percentage);
        Session::flash('message', "🎉 Hoàn thành! Điểm: {$score}/{$total} ({$percentage}%)");

        // Redirect đến trang kết quả
        return redirect()->route('quiz.result');
    }

    /**
     * Hiển thị trang kết quả
     */
    public function showResult()
    {
        // Lấy dữ liệu từ session flash
        $score = session('score', 0);
        $total = session('total', 30);
        $percentage = session('percentage', 0);
        $message = session('message', 'Chưa có kết quả');

        // Tính toán thêm cho view
        $correct = $score;
        $wrong = $total - $score;

        return view('quiz.result', compact('score', 'total', 'percentage', 'message', 'correct', 'wrong'));
    }
}