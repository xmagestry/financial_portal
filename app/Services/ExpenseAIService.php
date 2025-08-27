<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Rubix\ML\Datasets\Labeled;
use Rubix\ML\Classifiers\MultinomialNB;
use Rubix\ML\Transformers\TextNormalizer;
use Rubix\ML\Transformers\Tokenizer;
use Rubix\ML\Transformers\StopWordFilter;
use Rubix\ML\Transformers\TfIdfTransformer;
use Rubix\ML\Persisters\Filesystem;
use Rubix\ML\PersistentModel;

class ExpenseAIService
{
    protected string $modelPath = 'app/ai/expense_model.rbx';

    protected function settings(string $key, $default = null)
    {
        $row = DB::table('ai_settings')->where('key', $key)->value('value');
        return $row !== null ? (float) $row : $default;
    }

    protected function categories(): array
    {
        return DB::table('categories')->where('type', 'EXPENSE')->pluck('name', 'id')->toArray();
    }

    protected function categoryIdByName(string $name): ?int
    {
        return DB::table('categories')->where('type', 'EXPENSE')->where('name', $name)->value('id');
    }

    public function train(): array
    {
        $samples = DB::table('ai_training_samples')
            ->join('categories', 'categories.id', '=', 'ai_training_samples.category_id')
            ->where('categories.type', 'EXPENSE')
            ->select('ai_training_samples.text', 'categories.name as label')
            ->get();

        if ($samples->isEmpty()) {
            return [
                'ok' => false,
                'msg' => 'No training samples found.'
            ];
        }

        $dataset = new Labeled(
            $samples->pluck('text')->toArray(),
            $samples->pluck('label')->toArray()
        );

        $estimator = new PersistentModel(
            new MultinomialNB(),
            new Filesystem(storage_path($this->modelPath), true)
        );

        $estimator->setDatasetTransformers([
            new TextNormalizer(),
            new Tokenizer(),
            new StopWordFilter(),
            new TfIdfTransformer(),
        ]);

        $estimator->train($dataset);
        $estimator->save();

        return [
            'ok' => true,
            'msg' => 'Training completed successfully with ' . $samples->count() . ' samples.'
        ];
    }

    protected function loadModel(): ?PersistentModel
    {
        $fs = new Filesystem(storage_path($this->modelPath));
        if (!$fs->exists()) return null;

        /** @var PersistentModel $model */
        $model = PersistentModel::load($fs);
        return $model;
    }

    public function predictCategory(string $text): ?array
    {
        $model = $this->loadModel();
        if (!$model) return null;

        $probabilities = $model->proba([$text])[0] ?? [];
        if (empty($probabilities)) return null;

        $bestLabel = null;
        $bestProb = -1;
        foreach ($probabilities as $label => $prob) {
            if ($prob > $bestProb) {
                $bestProb = $prob;
                $bestLabel = $label;
            }
        }

        return [
            'label' => $bestLabel,
            'confidence' => round((float)$bestProb, 3),
        ];
    }

    public function autoAssign(array $expense): array
    {
        $minConf = $this->settings('expense_ai.min_confidence', 0.80);
        $maxAmt  = $this->settings('expense_ai.max_auto_amount', 20000);

        $text = trim(($expense['description'] ?? '') . ' ' . ($expense['vendor_name'] ?? ''));
        $pred = $this->predictCategory($text);

        if (!$pred) {
            return ['assign' => false, 'reason' => 'MODEL_UNAVAILABLE', 'pred' => null];
        }

        $assign = true;
        $reasons = [];

        if ($pred['confidence'] < $minConf) {
            $assign = false;
            $reasons[] = 'LOW_CONFIDENCE';
        }
        if ((float)($expense['amount'] ?? 0) > (float)$maxAmt) {
            $assign = false;
            $reasons[] = 'AMOUNT_EXCEEDS_LIMIT';
        }

        $catId = $this->categoryIdByName($pred['label']);

        return [
            'assign'     => $assign,
            'reasons'    => $reasons,
            'pred'       => $pred,
            'category_id'=> $catId,
        ];
    }
}
