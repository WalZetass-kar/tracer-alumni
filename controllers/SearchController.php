<?php
namespace Controllers;

require_once dirname(__DIR__) . '/models/NewsModel.php';
require_once dirname(__DIR__) . '/models/JobModel.php';

use Models\NewsModel;
use Models\JobModel;

class SearchController {
    private NewsModel $newsModel;
    private JobModel $jobModel;

    public function __construct() {
        $this->newsModel = new NewsModel();
        $this->jobModel = new JobModel();
    }

    public function search(string $query): array {
        $query = trim($query);
        if (empty($query)) {
            return [
                'success' => true,
                'query' => '',
                'results' => [
                    'news' => [],
                    'jobs' => []
                ]
            ];
        }

        $newsResults = $this->newsModel->searchNews($query);
        $jobsResults = $this->jobModel->searchJobs($query);

        return [
            'success' => true,
            'query' => $query,
            'results' => [
                'news' => $newsResults,
                'jobs' => $jobsResults
            ]
        ];
    }
}
