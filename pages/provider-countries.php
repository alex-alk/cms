<?php /*$scripts = ['script.js'];*/

$layout_title = 'Orders';
$breadcrumbs = ['Geography', 'Provider', 'Countries'];

require 'common/layout-begin.php'; ?>

<div class="card">
    <div class="mb" style="--mb:5">
        <form>
            <input type="search" class="input w" style="--w:49.5" placeholder="Search...">
        </form>
    </div>
    <table class="table" id="table">
        <thead class="bg-light thead-sm">
            <tr>
                <th>Provider</th>
                <th>Name</th>
                <th>Country code</th>
            </tr>
        </thead>
        <!--tbody>
            <?php foreach ($countries ?? [] as $country): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($country['provider_id']) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($country['name']) ?>
                    </td>
                    <td><?= htmlspecialchars($country['iso2'] ?? '') ?></td>
                </tr>
            <?php endforeach ?>
        </tbody-->
    </table>
    <div class="justify-between flex mt-7">
        <div>Showing 1 to 2 of 3 entries</div>
        <div>
            <nav>
                <ul class="flex">
                    <li>
                        <button class="rounded-l-sm" style="padding: 0.6rem 0.7rem; background-color: white; border: 1px solid #e5e8eb
;"><i class="fa-solid fa-angles-left"></i></button>
                    </li>
                    <li>
                        <button class="" style="padding: 0.6rem 0.7rem; background-color: white; border: 1px solid #e5e8eb
;"><i class="fa-solid fa-angle-left"></i></button>
                    </li>
                    <li>
                        <button class="" style="padding: 0.6rem 0.7rem; background-color: white; border: 1px solid #e5e8eb
;">1</button>
                    </li>
                    <li>
                        <button class="" style="padding: 0.6rem 0.7rem; background-color: white; border: 1px solid #e5e8eb
;">2</button>
                    </li>
                    <li>
                        <button class="rounded-l-sm" style="padding: 0.6rem 0.7rem; background-color: white; border: 1px solid #e5e8eb
;"><i class="fa-solid fa-angle-right"></i></button>
                    </li>
                    <li>
                        <button class="" style="padding: 0.6rem 0.7rem; background-color: white; border: 1px solid #e5e8eb
;"><i class="fa-solid fa-angles-right"></i></button>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<?php require 'common/layout-end.php'; ?>
<script>
const data = [
    { provider_id: 1, name: 'Hotel A', iso2: 'Antalya' },
    { provider_id: 2, name: 'Hotel B', iso2: 'Istanbul' }
];



</script>



