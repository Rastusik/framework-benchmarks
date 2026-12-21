"""Build the static leaderboard from the published README results."""

import html
import os
import pathlib
import re
import shutil

ROOT = pathlib.Path(__file__).resolve().parents[1]
SITE = ROOT / "site"
OUTPUT = ROOT / "_site"
METRICS = [
    ("RPS", 1),
    ("p95 (ms)", 2),
    ("p99 (ms)", 2),
    ("CPU/request (ms)", 3),
    ("Peak RAM (MiB)", 1),
    ("p95 at 50 RPS (ms)", 2),
    ("zrk CPU %", 1),
    ("DB CPU %", 1),
]


def metric_cell(value, precision):
    one, two = (float(part.strip()) for part in value.split("/"))
    return (
        f'<td data-one="{one}" data-two="{two}">'
        f'<span class="value-one">{one:,.{precision}f}</span>'
        '<span class="separator"> / </span>'
        f'<span class="value-two">{two:,.{precision}f}</span></td>'
    )


def framework_cell(value):
    limited = value.endswith(" ⚠")
    name = value.removesuffix(" ⚠")
    link = re.fullmatch(r"\[([^]]+)\]\((https://[^)]+)\)", name)
    if link:
        label = link[1]
        content = f'<a href="{html.escape(link[2], quote=True)}">{html.escape(label)}</a>'
    else:
        label = name
        content = html.escape(name)
    if limited:
        content += '<span class="limit-mark" title="Potential database or generator CPU bottleneck" aria-label="Potential CPU bottleneck">*</span>'
    return f'<th scope="row" data-name="{html.escape(label, quote=True)}">{content}</th>'


def table(title, identifier, rows):
    headers = '<th scope="col" data-type="text">Framework / runtime</th>'
    for index, (label, _) in enumerate(METRICS):
        sort = ' aria-sort="descending"' if index == 0 else ""
        headers += f'<th scope="col" data-type="number"{sort}>{html.escape(label)}</th>'
    body = []
    for row in rows:
        cells = framework_cell(row[0])
        cells += "".join(metric_cell(value, precision) for value, (_, precision) in zip(row[1:], METRICS, strict=True))
        body.append(f"<tr>{cells}</tr>")
    return f'''<section class="panel" aria-labelledby="{identifier}-title">
  <div class="panel-heading">
    <div>
      <h2 id="{identifier}-title">{html.escape(title)}</h2>
      <p>{len(rows)} configurations</p>
    </div>
    <span class="sort-hint" data-sort-hint>Ranked by 1 vCPU throughput</span>
  </div>
  <div class="table-scroll" role="region" aria-labelledby="{identifier}-title" tabindex="0">
    <table id="{identifier}" data-leaderboard="true">
      <caption class="sr-only">{html.escape(title)} benchmark results</caption>
      <thead><tr>{headers}</tr></thead>
      <tbody>{"".join(body)}</tbody>
    </table>
  </div>
</section>'''


def build():
    readme = (ROOT / "README.md").read_text()
    published = readme.split("<!-- BENCHMARK_RESULTS_START -->", 1)[1].split("<!-- BENCHMARK_RESULTS_END -->", 1)[0]
    run = re.search(r"/actions/runs/(\d+)", published)[1]
    tables = []
    count = 0
    for title, section in re.findall(r"^### ([^\n]+)\n(.*?)(?=^### |\Z)", published, re.M | re.S):
        rows = []
        for line in section.splitlines():
            if not line.startswith("| ") or line.startswith("| Framework"):
                continue
            cells = [cell.strip() for cell in line.strip("|").split("|")]
            if len(cells) == len(METRICS) + 1 and " / " in cells[1]:
                rows.append(cells)
        if not rows:
            raise ValueError(f"No paired results for {title}")
        latency = re.search(r", (\d+) µs database round trip$", title)
        if not latency:
            count += len(rows)
        # A table's id is its title's: "Full ORM (entities / models), 250 µs ..." is full-orm-entities-models-250us.
        category = title[:latency.start()] if latency else title
        identifier = re.sub(r"[^a-z0-9]+", "-", category.lower()).strip("-") + (f"-{latency[1]}us" if latency else "")
        tables.append(table(title, identifier, rows))
    # One table a category, then the same ones behind each database latency the run measured.
    if not tables or len({re.search(r'<table id="([^"]+)"', one)[1] for one in tables}) != len(tables):
        raise ValueError("Expected one table for each category and latency")

    template = (SITE / "index.html").read_text()
    # A fork's site is its own: its results, its repository and its address (GITHUB_REPOSITORY in a workflow).
    owner, _, name = os.environ.get("GITHUB_REPOSITORY", "ihxnnxs/framework-benchmarks").partition("/")
    template = template.replace("https://github.com/ihxnnxs/framework-benchmarks", f"https://github.com/{owner}/{name}")
    template = template.replace("https://ihxnnxs.github.io/framework-benchmarks", f"https://{owner.lower()}.github.io/{name}")
    page = template.replace("{{TABLES}}", "\n".join(tables))
    page = page.replace("{{COUNT}}", str(count)).replace("{{RUN}}", run)
    OUTPUT.mkdir(exist_ok=True)
    (OUTPUT / "index.html").write_text(page)
    for asset in ("style.css", "app.js", "social-preview.png"):
        shutil.copyfile(SITE / asset, OUTPUT / asset)
    (OUTPUT / ".nojekyll").touch()


if __name__ == "__main__":
    build()
