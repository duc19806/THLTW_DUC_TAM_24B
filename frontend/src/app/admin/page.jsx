import DashboardOverview from "@/components/admin/DashboardOverview";

export const metadata = { title: "Tổng quan" };

export default function AdminHomePage() {
  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-bold">Tổng quan</h1>
      <DashboardOverview />
    </div>
  );
}
