<?php

namespace App\Http\Controllers;

use App\Models\SeasonRange;
use App\Models\Seasons;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    public function index()
    {
        $seasons = Seasons::with('ranges')->paginate(10);
        return view('seasons.index', compact('seasons'));
    }

    public function create()
    {
        return view('seasons.create'); 
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'SeasonTitleEl' => 'required|string|max:255',
            'SeasonTitleEn' => 'required|string|max:255',
            'start_day' => 'required|array',
            'stop_day' => 'required|array',
            'start_month' => 'required|array',
            'stop_month' => 'required|array',
            'start_day.*' => 'required|integer|min:1|max:31',
            'stop_day.*' => 'required|integer|min:1|max:31',
            'start_month.*' => 'required|integer|min:1|max:12',
            'stop_month.*' => 'required|integer|min:1|max:12',
        ]);

        // Create Season
        $season = Seasons::create([
            'title_el' => $request->SeasonTitleEl,
            'title_en' => $request->SeasonTitleEn,
        ]);

        // Store Date Ranges
        foreach ($request->start_day as $key => $startDay) {
            SeasonRange::create([
                'season_id' => $season->id,
                'start_day' => $startDay,
                'stop_day' => $request->stop_day[$key],
                'start_month' => $request->start_month[$key],
                'stop_month' => $request->stop_month[$key],
            ]);
        }

        return redirect()->route('season_lisitng')->with('success', 'Season added successfully!');
    }

    public function edit($id)
    {
        $season = Seasons::with('ranges')->find($id);

        return view('seasons.edit', compact('season'));
    }

    public function update(Request $request,$id)
    {
        // Validate the request
        $request->validate([
            'SeasonTitleEl' => 'required|string|max:255',
            'SeasonTitleEn' => 'required|string|max:255',
            'start_day' => 'required|array',
            'stop_day' => 'required|array',
            'start_month' => 'required|array',
            'stop_month' => 'required|array',
            'start_day.*' => 'required|integer|min:1|max:31',
            'stop_day.*' => 'required|integer|min:1|max:31',
            'start_month.*' => 'required|integer|min:1|max:12',
            'stop_month.*' => 'required|integer|min:1|max:12',
        ]);

        $season = Seasons::find($id);
        $season->update([
            'title_el' => $request->SeasonTitleEl,
            'title_en' => $request->SeasonTitleEn,
        ]);

        SeasonRange::where('season_id', $id)->delete();

        foreach ($request->start_day as $key => $startDay) {
            SeasonRange::create([
                'season_id' => $season->id,
                'start_day' => $request->start_day[$key],
                'stop_day' => $request->stop_day[$key],
                'start_month' => $request->start_month[$key],
                'stop_month' => $request->stop_month[$key],
            ]);
        }

        return redirect()->route('season_lisitng')->with('success', 'Season updated successfully!');
    }

    public function destroy($id)
    {
        $season = Seasons::findOrFail($id);
        $season->delete();
        return redirect()->route('season_lisitng')->with('success', 'Season deleted successfully.');
    }

}
