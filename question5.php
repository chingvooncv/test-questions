<?php
session_start();

// --- 1. DATA STRUCTURES (Classes) ---

class Poll {
    public $id;
    public $question;
    public $options = []; // Array of ['text' => '...', 'count' => 0]

    public function __construct($question, $optionsRaw) {
        $this->id = uniqid();
        $this->question = $question;
        
        // Convert raw text lines into option objects
        foreach ($optionsRaw as $index => $optText) {
            if (trim($optText) !== '') {
                // We use the array index (0, 1, 2) as the Option ID
                $this->options[] = ['text' => trim($optText), 'count' => 0];
            }
        }
    }
}

// --- 2. BACKEND LOGIC ---

// Initialize "Database" in Session if not exists
if (!isset($_SESSION['polls'])) {
    $_SESSION['polls'] = [];
}
if (!isset($_SESSION['user_votes'])) {
    $_SESSION['user_votes'] = []; // Tracks which polls this user has voted on
}

$message = "";

// HANDLE ACTIONS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // A. Admin Creates Poll
    if (isset($_POST['action']) && $_POST['action'] === 'create_poll') {
        $question = $_POST['question'];
        $optionsRaw = explode("\n", $_POST['options']); // Split text area by line
        
        if ($question && count($optionsRaw) > 1) {
            $newPoll = new Poll($question, $optionsRaw);
            $_SESSION['polls'][$newPoll->id] = $newPoll;
            $message = "✅ Poll Created Successfully!";
        } else {
            $message = "❌ Error: Need a question and at least 2 options.";
        }
    }

    // B. User Votes
    if (isset($_POST['action']) && $_POST['action'] === 'vote') {
        $pollId = $_POST['poll_id'];
        $optionIndex = $_POST['option_index'];

        // 1. Check if user already voted
        if (in_array($pollId, $_SESSION['user_votes'])) {
            $message = "⚠️ You have already voted on this poll!";
        } else {
            // 2. Cast Vote
            // Note: Since objects in session are serialized, we must reference carefully
            $_SESSION['polls'][$pollId]->options[$optionIndex]['count']++;
            
            // 3. Mark user as voted
            $_SESSION['user_votes'][] = $pollId;
            $message = "✅ Vote Cast Successfully!";
        }
    }
    
    // C. Reset (For Demo purposes)
    if (isset($_POST['action']) && $_POST['action'] === 'reset') {
        session_destroy();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Voting System</title>
</head>
<body>

<h1>Simple Voting System</h1>

<?php if ($message): ?>
    <p>
        <?= $message ?>
    </p>
<?php endif; ?>

<div class="section" style="border: 1px solid grey; padding: 10px; margin: 10px 0;">
    <h3>Admin: Create a Poll</h3>
    <form method="POST">
        <input type="hidden" name="action" value="create_poll">
        <label><strong>Question:</strong></label><br>
        <input type="text" name="question" required  placeholder="e.g., What is your favorite programming language?"><br>
        
        <label><strong>Options (One per line):</strong></label><br>
        <textarea name="options" rows="4" required  placeholder="PHP&#10;Java&#10;Python"></textarea><br><br>
        
        <button type="submit">Create Poll</button>
    </form>
</div>

<div class="section" style="border: 1px solid grey; padding: 10px; margin: 10px 0;">
    <h3>User: Active Polls</h3>
    <?php if (empty($_SESSION['polls'])): ?>
        <p>No polls available yet.</p>
    <?php else: ?>
        <?php foreach ($_SESSION['polls'] as $poll): ?>
            <div class="poll-card">
                <h3><?= htmlspecialchars($poll->question) ?></h3>
                
                <?php if (in_array($poll->id, $_SESSION['user_votes'])): ?>
                    <p><em>✅ You have voted. See results below.</em></p>
                <?php else: ?>
                    <form method="POST">
                        <input type="hidden" name="action" value="vote">
                        <input type="hidden" name="poll_id" value="<?= $poll->id ?>">
                        
                        <?php foreach ($poll->options as $index => $opt): ?>
                            <label>
                                <input type="radio" name="option_index" value="<?= $index ?>" required>
                                <?= htmlspecialchars($opt['text']) ?>
                            </label><br>
                        <?php endforeach; ?>
                        <br>
                        <button type="submit">Submit Vote</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="section" style="border: 1px solid grey; padding: 10px; margin: 10px 0;">
    <h3>Results</h3>
    <?php if (empty($_SESSION['polls'])): ?>
        <p>No data to display.</p>
    <?php else: ?>
        <?php foreach ($_SESSION['polls'] as $poll): ?>
            <?php 
                // Calculate Total Votes for Percentage
                $totalVotes = 0;
                foreach ($poll->options as $opt) { $totalVotes += $opt['count']; }
            ?>
            <div class="poll-card">
                <h3><?= htmlspecialchars($poll->question) ?> <span>(Total: <?= $totalVotes ?>)</span></h3>
                
                <?php foreach ($poll->options as $opt): ?>
                    <div>
                        <strong><?= htmlspecialchars($opt['text']) ?></strong>: <?= $opt['count'] ?> votes
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<form method="POST">
    <input type="hidden" name="action" value="reset">
    <button type="submit">Reset All Data</button>
</form>

</body>
</html>