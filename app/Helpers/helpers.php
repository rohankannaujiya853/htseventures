<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class BinaryTreeController extends Controller
{
    // 1. Get complete binary tree structure
    public function getBinaryTree($memberId, $level = 0, $maxLevel = 5)
    {
        // Limit depth to avoid infinite recursion
        if ($level > $maxLevel) return null;
        
        $user = User::where('memberId', $memberId)->first();
        if (!$user) return null;
        
        $leftChild = User::where('upline', $memberId)->where('side', 'L')->first();
        $rightChild = User::where('upline', $memberId)->where('side', 'R')->first();
        
        return [
            'member_id' => $user->memberId,
            'name' => $user->name,
            'level' => $level,
            'side' => $user->side ?? 'Root',
            'sponsor' => $user->SponsorId,
            'left' => $leftChild ? $this->getBinaryTree($leftChild->memberId, $level + 1, $maxLevel) : null,
            'right' => $rightChild ? $this->getBinaryTree($rightChild->memberId, $level + 1, $maxLevel) : null,
        ];
    }

    // 2. Get direct children (left & right)
    public function getDirectChildren($memberId)
    {
        $leftChild = User::where('upline', $memberId)->where('side', 'L')->first();
        $rightChild = User::where('upline', $memberId)->where('side', 'R')->first();
        
        return [
            'left' => $leftChild ? [
                'member_id' => $leftChild->memberId,
                'name' => $leftChild->name,
                'email' => $leftChild->email,
                'status' => $leftChild->status,
                'created_at' => $leftChild->created_at,
            ] : null,
            'right' => $rightChild ? [
                'member_id' => $rightChild->memberId,
                'name' => $rightChild->name,
                'email' => $rightChild->email,
                'status' => $rightChild->status,
                'created_at' => $rightChild->created_at,
            ] : null,
        ];
    }

    // 3. Count total downline (all levels)
    public function getTotalDownline($memberId)
    {
        $count = 0;
        $queue = [$memberId];
        
        while (!empty($queue)) {
            $currentId = array_shift($queue);
            
            $children = User::where('upline', $currentId)->get();
            foreach ($children as $child) {
                $count++;
                $queue[] = $child->memberId;
            }
        }
        
        return $count;
    }

    // 4. Count left and right side separately
    public function getLeftRightCount($memberId)
    {
        $leftCount = $this->countSideDownline($memberId, 'L');
        $rightCount = $this->countSideDownline($memberId, 'R');
        
        return [
            'left_count' => $leftCount,
            'right_count' => $rightCount,
            'total_count' => $leftCount + $rightCount,
        ];
    }

    // 5. Helper function to count specific side downline
    private function countSideDownline($memberId, $side)
    {
        // Get the direct child on specified side
        $directChild = User::where('upline', $memberId)->where('side', $side)->first();
        
        if (!$directChild) return 0;
        
        // Count all downline of that child + the child itself
        return 1 + $this->getTotalDownline($directChild->memberId);
    }

    // 6. Get tree by levels (level-wise data)
    public function getTreeByLevels($memberId, $maxLevel = 5)
    {
        $levels = [];
        $queue = [['id' => $memberId, 'level' => 0]];
        
        while (!empty($queue)) {
            $current = array_shift($queue);
            $currentId = $current['id'];
            $currentLevel = $current['level'];
            
            if ($currentLevel > $maxLevel) break;
            
            $user = User::where('memberId', $currentId)->first();
            if (!$user) continue;
            
            // Initialize level array if not exists
            if (!isset($levels[$currentLevel])) {
                $levels[$currentLevel] = [];
            }
            
            $levels[$currentLevel][] = [
                'member_id' => $user->memberId,
                'name' => $user->name,
                'side' => $user->side ?? 'Root',
                'upline' => $user->upline,
                'sponsor' => $user->SponsorId,
            ];
            
            // Add children to queue
            $children = User::where('upline', $currentId)->get();
            foreach ($children as $child) {
                $queue[] = ['id' => $child->memberId, 'level' => $currentLevel + 1];
            }
        }
        
        return $levels;
    }

    // 7. Check if member can be placed under specific upline
    public function canPlaceUnder($uplineMemberId)
    {
        $leftChild = User::where('upline', $uplineMemberId)->where('side', 'L')->first();
        $rightChild = User::where('upline', $uplineMemberId)->where('side', 'R')->first();
        
        return [
            'can_place' => (!$leftChild || !$rightChild),
            'available_sides' => [
                'left' => !$leftChild,
                'right' => !$rightChild,
            ]
        ];
    }

    // 8. Get complete genealogy (upline chain)
    public function getGenealogy($memberId)
    {
        $genealogy = [];
        $currentId = $memberId;
        
        while ($currentId) {
            $user = User::where('memberId', $currentId)->first();
            if (!$user) break;
            
            $genealogy[] = [
                'member_id' => $user->memberId,
                'name' => $user->name,
                'level' => count($genealogy),
                'upline' => $user->upline,
                'side' => $user->side,
            ];
            
            $currentId = $user->upline;
        }
        
        return array_reverse($genealogy); // Root to current member
    }

    // 9. Find next available position in tree
    public function findNextAvailablePosition($rootMemberId)
    {
        $queue = [$rootMemberId];
        
        while (!empty($queue)) {
            $currentId = array_shift($queue);
            
            $leftChild = User::where('upline', $currentId)->where('side', 'L')->first();
            $rightChild = User::where('upline', $currentId)->where('side', 'R')->first();
            
            if (!$leftChild) {
                return ['upline' => $currentId, 'side' => 'L'];
            }
            
            if (!$rightChild) {
                return ['upline' => $currentId, 'side' => 'R'];
            }
            
            $queue[] = $leftChild->memberId;
            $queue[] = $rightChild->memberId;
        }
        
        return null;
    }

    // 10. API Routes for frontend
    public function showTree($memberId)
    {
        $tree = $this->getBinaryTree($memberId);
        $counts = $this->getLeftRightCount($memberId);
        
        return response()->json([
            'success' => true,
            'tree' => $tree,
            'counts' => $counts,
        ]);
    }

    public function getTreeData(Request $request)
    {
        $memberId = $request->member_id;
        $maxLevel = $request->max_level ?? 5;
        
        return response()->json([
            'tree' => $this->getBinaryTree($memberId, 0, $maxLevel),
            'levels' => $this->getTreeByLevels($memberId, $maxLevel),
            'counts' => $this->getLeftRightCount($memberId),
            'genealogy' => $this->getGenealogy($memberId),
        ]);
    }
}