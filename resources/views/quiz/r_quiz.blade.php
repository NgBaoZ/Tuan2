<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm Tra An Toàn Giao Thông</title>
    <link rel="stylesheet" href="{{ asset('/css/quiz.css') }}">
</head>
<body>
    <div class="quiz-container">
        <form id="quiz-form" method="POST" action="{{ route('r_quiz.submit') }}">
            @csrf
            <div class="question-area">
                <h2>Kiểm Tra An Toàn Giao Thông - {{ $questions->count() }} Câu Hỏi</h2>
                @foreach($questions as $question)
                    <div class="question" data-index="{{ $question->question_number }}">
                        <button type="button" class="flag-btn">Đánh dấu</button>
                        <div class="question-content">
                            <p>{{ $question->question_number }}. {{ $question->title }}</p>
                            @if($question->audio)  <!-- Nếu có audio -->
                                <audio src="{{ $question->audio }}" controls></audio>
                            @endif
                            <!-- Nếu có hình, thêm img src="{{ $question->image }}" nếu thêm trường image -->
                            <div class="options">
                                @foreach($question->options as $key => $option)
                                    <label>
                                        <input type="radio" name="q{{ $question->question_number }}" value="{{ $key }}">
                                        {{ $key }}. {{ $option }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="sidebar">
                <div class="timer">
                    <span id="timer-text">Thời gian: 20:00</span>
                    <div class="progress-bar">
                        <div class="progress" id="progress-bar"></div>
                    </div>
                </div>
                <div class="question-list">
                    @for($i = 1; $i <= 30; $i++)
                        <button type="button" onclick="scrollToQuestion({{ $i }})" data-index="{{ $i }}">{{ $i }}</button>
                    @endfor
                </div>
            </div>
        </form>
    </div>
    <button type="button" class="submit-btn" onclick="submitQuiz()">Nộp bài</button>

    <script>
        let timeLeft = 1200;  // 20 phút, đổi thành 1800 cho 30 phút nếu cần
        const timerText = document.getElementById('timer-text');
        const progressBar = document.getElementById('progress-bar');
        const quizForm = document.getElementById('quiz-form');

        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerText.textContent = `Thời gian: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            const progressWidth = (timeLeft / 1200) * 100;
            progressBar.style.width = `${progressWidth}%`;
            if (timeLeft > 0) timeLeft--;
            else {
                clearInterval(timerInterval);
                alert('Hết thời gian!');
                submitQuiz();
            }
        }
        const timerInterval = setInterval(updateTimer, 1000);
        updateTimer();

        function scrollToQuestion(index) {
            const question = document.querySelector(`.question[data-index="${index}"]`);
            if (question) question.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        document.querySelectorAll('.flag-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const question = btn.closest('.question');
                const index = question.dataset.index;
                const listBtn = document.querySelector(`.question-list button[data-index="${index}"]`);
                btn.classList.toggle('flagged');
                listBtn.classList.toggle('flagged');
            });
        });

        function submitQuiz() {
            if (confirm('Bạn có chắc muốn nộp bài?')) quizForm.submit();
        }
    </script>
</body>
</html>