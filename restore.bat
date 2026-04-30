@echo off
cd ..
echo Menyalin folder cleanhub...
xcopy ci3_project cleanhub /E /I /H /Y > nul
echo Menghapus isi ci3_project...
cd ci3_project
for /d %%x in (*) do rmdir /s /q "%%x"
for %%x in (*) do (
    if not "%%x"=="restore.bat" del /q "%%x"
)
cd ..
echo Mengekstrak ci3_project.zip...
tar -xf ci3_project.zip
echo Selesai!
